# Performance & Production Deployment Guide

## Summary of Optimizations
1. **Instant SPA-like Navigation (`wire:navigate.hover` + `@persist('sidebar')`)**
   - Dashboard, header, sidebar, and settings links prefetch on hover (`wire:navigate.hover`).
   - The sidebar shell is wrapped in `@persist('sidebar')` with a `livewire:navigated` hook that keeps `data-current` and `aria-current="page"` synchronized across transitions.
2. **Non-Blocking Queued Emails (`App\Jobs\SendResendEmailJob`)**
   - Customer review invitation emails (`ShopEditController::sendCustomerLink`) and new review alerts (`GoogleReviewObserver::created`) dispatch `SendResendEmailJob` asynchronously with `3` tries and `[10, 30, 60]` second backoff.
3. **Versioned Caching & HTTP ETags**
   - `PublicShopController` caches landing, directory, and shop detail payloads with versioned keys (`App\Support\ShopCache`), attaches `Cache-Control` and `ETag` headers, and returns `304 Not Modified` when `If-None-Match` matches.
   - `ShopEditController::client` and `AdminController::dashboard`/`analytics` cache read-heavy aggregates and invalidate automatically via model hooks.
4. **Database Query & Index Audit**
   - Eliminated N+1 event count queries in `ShopController::dashboard()` using `withCount`, collapsed multi-query status/event aggregates into single `GROUP BY` queries, and added composite indexes in `2026_12_29_000001_add_performance_indexes.php`.

---

## Production Deploy Commands

Run after pulling new releases on a persistent server or container:

```bash
composer install --no-dev --optimize-autoloader --no-interaction
npm ci && npm run build
php artisan migrate --force
php artisan optimize
```

*(Note: `Dockerfile.vercel` already runs `config:cache`, `route:cache`, and `view:cache` at container startup when `APP_KEY` is present.)*

### Queue Worker for `SendResendEmailJob`
Run a dedicated queue worker (via Supervisor, systemd, or a background worker container) so queued Resend emails process immediately with retries:

```bash
php artisan queue:work --queue=default --tries=3 --backoff=10,30,60 --sleep=1 --max-time=3600
```

For high concurrency, configure Redis in `.env` / production environment variables:

```env
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

---

## Preparing for Cloudflare Edge & CDN Migration

1. **Immutable Vite Build Assets (`/build/*`)**
   - Vite outputs content-hashed filenames under `public/build/assets/*`.
   - Configure a Cloudflare Cache Rule for URI Path starting with `/build/`:
     - **Cache eligibility**: Eligible for cache
     - **Edge TTL**: `1 year` (`31536000` seconds)
     - **Browser Cache-Control**: `public, max-age=31536000, immutable`
2. **Public Marketing & Directory Pages (`/`, `/about`, `/services`, `/shops`, `/shops/{slug}`)**
   - `PublicShopController::index` and `show` already emit `ETag` and `Cache-Control: public, max-age=30|60, stale-while-revalidate=60|120` headers so Cloudflare and browsers can revalidate with lightweight `304 Not Modified` responses.
   - Bypass Cloudflare HTML caching for authenticated/mutating paths (`/dashboard*`, `/admin*`, `/settings*`, `/login`, `/register`, `/r/*`, `/livewire*`, `/billing/webhook`) and whenever a `growable-session` cookie is present.
3. **Trusted Proxies**
   - `bootstrap/app.php` trusts proxy headers (`$middleware->trustProxies(at: '*')`) and `AppServiceProvider` enforces HTTPS in production, ensuring Cloudflare `CF-Connecting-IP` / `X-Forwarded-Proto` work cleanly with rate limiters (`throttle:30,1` on `/r/{token}`).
