---

### User / Customer — Detailed Features

---

#### Public (No Login Required)

- View the site and landing page
- Browse high reviewed shops
- Search shops registered in the app
- View any shop profile (triggers **record visit** with timestamp)
- View shop details — overview, description, about, offers, address, website
- View shop services and products
- View shop photos
- See shop's Google rating and review count

---

#### QR / Link Flow (No Login Required)

- Scan QR code or open shared link
- App **records engagement** with timestamp and source
- Redirected to Google Review page
- App records the redirect happened
- **Rate limiting enforced** — IP-based and token-based throttle on the redirect endpoint to prevent scan inflation by bots or competitors

---

#### Add Review Flow

- On shop profile, option to **Add Review** appears
- Redirect user using the **QR / Link Flow**

### Three Customer Types

#### 1. Walk-in Customer

- Customer physically visits the shop
- Sees a QR code displayed at the shop (counter, table, door)
- Scans QR → app records engagement → redirected to Google Review

#### 2. New Customer (after service/visit)

- Just completed a service or visit
- Shop owner sends them a link (WhatsApp, SMS, etc.)
- Customer opens link → app records engagement → redirected to Google Review

#### 3. Past Customer (with contact info)

- Shop owner already has their contact details
- Shop owner sends them the review link via WhatsApp/SMS/email
- Customer opens link → app records engagement → redirected to Google Review

---

### Client — Detailed Features

#### Account & Shop Management

- Register and manage a client account
- Create multiple shops under one account
- Switch between shops from a single dashboard
- Each shop has its own profile, analytics and review set

---

#### Shop Setup & Profile

- Set shop name, category, description, overview and about section
- Upload shop photos and cover image
- Add address (with Google Maps link)
- Add website URL
- List opening hours
- Add offers and promotions
- List services and/or products with photos, descriptions and prices
- OR import all of the above via Google Business Profile API *(not yet confirmed — under testing)*
- Choose shop visibility (draft, active, hidden)

---

#### QR & Review Collection

- Generate a unique QR code per shop
- Generate a shareable link per shop
- When customer scans QR or opens link:
    - App records the engagement with timestamp
    - App records the source (QR, shared link, direct, search) and medium (WhatsApp, SMS, email, etc.)
    - Customer is redirected to Google Review
    - App records that the redirect happened with timestamp
- Client can download or print their QR code
- Client can see scan count and redirect count with timestamps

---

#### Review Management

*(Reviews fetched from Google API, stored locally, refreshed on a defined cadence)*

- View all reviews pulled from Google for their shop
- See overall rating and star breakdown (5★ 4★ 3★ 2★ 1★)
- Sort by date (newest, oldest)
- Sort by rating (highest, lowest)
- Filter by source (QR, direct, search)
- Filter by star rating
- Filter by date range
- If Google API is unavailable, dashboard shows last known rating from snapshots with a "last updated" timestamp

---

#### Shop Analytics & Traffic

- Total shop profile views with timestamps
- QR code scan count with timestamps
- Redirect to Google count with timestamps
- Link click count
- Traffic sources breakdown (direct, search, QR, shared link) with medium breakdown (WhatsApp, SMS, email)
- Google rating snapshots over time (weekly/monthly trend)
- Customer engagement trend (weekly/monthly view)

---

#### Content Management

- Add, edit and delete services and products
- Upload, reorder and delete shop photos
- Update offers and promotions
- Edit all shop details at any time
- Preview how the shop looks to the public

---

#### Notifications

*(Triggered by backend jobs watching shop_events and google_reviews)*

- New review received (fetched from Google)
- QR scan milestone (e.g. 100 scans)
- Review flagged or removed by admin
- Shop status change (approved, suspended)

---

#### Future / Paid Features

- Paid push to top of search results
- Featured shop badge
- Priority placement in category listings
- Promoted offers

---

### Admin — Detailed Features

#### Client Management

- View all registered clients
- Approve or reject new client registrations
- Suspend or reactivate a client account
- Delete a client account (soft delete)
- View all shops under a client
- Assign or change client roles

#### Shop Management

- View all shops on the platform
- Approve or reject new shop submissions
- Suspend or remove a shop (soft delete)
- Edit any shop details if needed
- Override shop visibility (force hide/show)
- View shop's QR code and shareable link

#### Review Management

- View all reviews fetched from Google across all shops
- View review count per shop (leaderboard view)

#### Platform Analytics

- Total shops on platform
- Total clients
- Total QR scans across all shops
- Total redirects to Google across all shops
- Total shop profile views across all shops
- Traffic sources breakdown platform-wide
- Most active shops (by scans, views, redirects)
- Engagement trend over time (weekly/monthly)
- Google rating distribution across all shops

#### System Management

- Manage shop categories
- Site-wide settings and configuration
- Audit log — every admin action logged with timestamp and actor

---

### Full Database Schema — 17 Tables

#### 1. `users`

```
id                  BIGINT PK
name                VARCHAR(255)
email               VARCHAR(255) UNIQUE
password            VARCHAR(255)
role                ENUM(client, admin)
phone               VARCHAR(20) NULL
status              ENUM(active, suspended)
email_verified_at   TIMESTAMP NULL
remember_token      VARCHAR(100)
created_at          TIMESTAMP
updated_at          TIMESTAMP
deleted_at          TIMESTAMP NULL
```

> Soft deletes added. `deleted_at` handled by Laravel `SoftDeletes` trait.
> 

---

#### 2. `shop_categories`

```
id                  BIGINT PK
name                VARCHAR(100)
slug                VARCHAR(100) UNIQUE
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

---

#### 3. `shops`

```
id                  BIGINT PK
user_id             BIGINT FK → users
category_id         BIGINT FK → shop_categories
name                VARCHAR(255)
slug                VARCHAR(255) UNIQUE
description         TEXT
overview            TEXT
about               TEXT
address             VARCHAR(255)
google_maps_url     VARCHAR(500)
website_url         VARCHAR(500)
cover_photo         VARCHAR(500)
qr_token            VARCHAR(100) UNIQUE
google_review_url   VARCHAR(500)
google_place_id     VARCHAR(255) UNIQUE
status              ENUM(draft, active, hidden, suspended)
created_at          TIMESTAMP
updated_at          TIMESTAMP
deleted_at          TIMESTAMP NULL
```

> Soft deletes added. `deleted_at` handled by Laravel `SoftDeletes` trait.
> 

---

#### 4. `shop_photos`

```
id                  BIGINT PK
shop_id             BIGINT FK → shops
url                 VARCHAR(500)
order               INT DEFAULT 0
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

---

#### 5. `shop_hours`

```
id                  BIGINT PK
shop_id             BIGINT FK → shops
day_of_week         TINYINT (0=Sunday, 6=Saturday)
open_time           TIME NULL
close_time          TIME NULL
is_closed           BOOLEAN DEFAULT FALSE
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

> `updated_at` added for consistency.
> 

---

#### 6. `shop_items`

```
id                  BIGINT PK
shop_id             BIGINT FK → shops
type                ENUM(service, product)
name                VARCHAR(255)
description         TEXT
price               DECIMAL(10,2) NULL
price_label         VARCHAR(100) NULL
photo_url           VARCHAR(500)
order               INT DEFAULT 0
status              ENUM(active, hidden)
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

> `price` is now nullable to support "price on request" items. `price_label` added for display text (e.g. "From ₱500", "Contact us").
> 

---

#### 7. `offers`

```
id                  BIGINT PK
shop_id             BIGINT FK → shops
title               VARCHAR(255)
description         TEXT
valid_from          TIMESTAMP NULL
valid_until         TIMESTAMP NULL
status              ENUM(active, expired, hidden)
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

> `valid_from` and `valid_until` upgraded from `DATE` to `TIMESTAMP` to support time-of-day offer expiry.
> 

---

#### 8. `shop_events`

*(All raw engagement tracking — deduplicated per session within 30-minute windows)*

```
id                  BIGINT PK
shop_id             BIGINT FK → shops
event_type          ENUM(qr_scan, link_click, profile_view, google_redirect)
source              ENUM(qr, direct, search, shared_link)
medium              VARCHAR(50) NULL
session_id          VARCHAR(255)
ip_address          VARCHAR(255)
user_agent          TEXT
created_at          TIMESTAMP
```

> `source` enum simplified and stabilised — `whatsapp` removed as a source value. `medium` column added as `VARCHAR(50) NULL` to capture the specific channel (whatsapp, sms, email, instagram, etc.) without requiring enum migrations as channels grow.
> 

---

#### 9. `google_rating_snapshots`

```
id                  BIGINT PK
shop_id             BIGINT FK → shops
rating              DECIMAL(2,1)
review_count        INT
fetched_at          TIMESTAMP
```

---

#### 10. `google_reviews`

```
id                  BIGINT PK
shop_id             BIGINT FK → shops
google_review_id    VARCHAR(255) UNIQUE
author_name         VARCHAR(255)
rating              TINYINT
body                TEXT
reviewed_at         TIMESTAMP
fetched_at          TIMESTAMP
updated_at          TIMESTAMP
```

> `updated_at` added. When a re-fetch detects a changed body or rating on an existing `google_review_id`, the row is updated and `updated_at` reflects when the change was recorded.
> 

---

#### 11. `notifications`

*(Fired by background jobs — not user-generated)*

```
id                  BIGINT PK
user_id             BIGINT FK → users
shop_id             BIGINT FK → shops NULL
type                ENUM(new_review, qr_milestone, shop_status_change, review_flagged)
message             TEXT
is_read             BOOLEAN DEFAULT FALSE
read_at             TIMESTAMP NULL
created_at          TIMESTAMP
```

> `read_at` added. Set when `is_read` flips to `TRUE`. Enables future analytics on notification response time and stale alert detection.
> 

---

#### 12. `plans`

*(Stub table for future paid features — not yet active)*

```
id                  BIGINT PK
name                VARCHAR(100)
price               DECIMAL(10,2)
features            JSON
is_active           BOOLEAN DEFAULT FALSE
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

> Note: A `user_plans` pivot table (Table 16) is included now as a stub so the association layer exists when plans are activated — no migration needed later.
> 

---

#### 13. `admin_actions`

```
id                  BIGINT PK
admin_id            BIGINT FK → users
action_type         VARCHAR(100)
target_type         ENUM(shop, client, review, system)
target_id           BIGINT NULL
notes               TEXT NULL
created_at          TIMESTAMP
```

---

#### 14. `audit_trail`

```
id                  BIGINT PK
user_id             BIGINT FK → users NULL
event               VARCHAR(255)
auditable_type      VARCHAR(255)
auditable_id        BIGINT
old_values          JSON NULL
new_values          JSON NULL
url                 VARCHAR(500) NULL
ip_address          VARCHAR(255) NULL
user_agent          TEXT NULL
created_at          TIMESTAMP
```

---

#### 15. `system_settings`

```
id                  BIGINT PK
key                 VARCHAR(100) UNIQUE
value               TEXT
updated_by          BIGINT FK → users NULL
created_at          TIMESTAMP
updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
```

> `updated_at` now has an explicit default and auto-update rule.
> 

---

#### 16. `user_plans` *(new — stub)*

```
id                  BIGINT PK
user_id             BIGINT FK → users
plan_id             BIGINT FK → plans
status              ENUM(active, cancelled, expired)
starts_at           TIMESTAMP NULL
ends_at             TIMESTAMP NULL
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

> Pivot table linking users to plans. Stubbed now — no active logic yet. Prevents a schema migration when paid features go live.
> 

---

#### 17. `google_fetch_log` *(new)*

```
id                  BIGINT PK
shop_id             BIGINT FK → shops
fetch_type          ENUM(reviews, rating, business_profile)
status              ENUM(success, failed, rate_limited)
reviews_fetched     INT NULL
error_message       TEXT NULL
fetched_at          TIMESTAMP
```

> Tracks every Google API fetch attempt per shop. Enables cadence management, quota monitoring, and debugging failed fetches. When `status = failed` or `rate_limited`, the client dashboard falls back to the last successful `google_rating_snapshots` row for that shop.
> 

---

### Table Summary

| # | Table | Purpose |
| --- | --- | --- |
| 1 | users | All accounts (client + admin) — soft delete |
| 2 | shop_categories | Shop classification |
| 3 | shops | Core shop profile — soft delete |
| 4 | shop_photos | Shop photo gallery |
| 5 | shop_hours | Opening hours per day |
| 6 | shop_items | Services and products — nullable price |
| 7 | offers | Promotions and deals — timestamp expiry |
| 8 | shop_events | Raw engagement tracking — source/medium split |
| 9 | google_rating_snapshots | Periodic rating fetches |
| 10 | google_reviews | Individual reviews from Google — tracks edits |
| 11 | notifications | Client notifications — with read_at timestamp |
| 12 | plans | Subscription plan stubs for future paid features |
| 13 | admin_actions | Admin activity log |
| 14 | audit_trail | Full system change history |
| 15 | system_settings | Platform configuration |
| 16 | user_plans | User ↔ plan pivot — stub |
| 17 | google_fetch_log | Google API fetch cadence and failure tracking |

---

### Tech Stack

#### Core

| Layer | Technology | Role |
| --- | --- | --- |
| **Backend** | Laravel 13 | Core application and business logic |
| **Frontend** | Livewire 4 | Interactive PHP-based frontend |
| **Templating** | Blade Templates | Layouts and reusable frontend components |
| **CSS** | Tailwind CSS 4 | Modern responsive UI design |
| **Components** | Flux UI | Component library — free components initially |
| **JS** | Alpine.js | Lightweight client-side interaction |

#### Data & Storage

| Layer | Technology | Role |
| --- | --- | --- |
| **Database** | Supabase PostgreSQL | Managed relational database |
| **File Storage** | Supabase Storage | Shop photos, cover images, item photos |
| **Cache** | Upstash Redis | Analytics caching, session, rate limiting |
| **Queue** | Laravel Queues via Redis | Background jobs — Google API fetches, notifications |

#### Integrations

| Layer | Technology | Role |
| --- | --- | --- |
| **Google Reviews** | Google Places API | Fetch reviews and ratings periodically |
| **Google Business** | Google Business Profile API | Import shop details *(not yet confirmed — under testing)* |
| **QR Generation** | Laravel QR Package | Generate unique QR codes per shop |
| **Email** | Resend | Transactional notifications and receipts |
| **Payments** | PayMongo / HitPay | Future paid features |

#### Infrastructure (still not final- just suggested by ai)

| Layer | Technology | Role |
| --- | --- | --- |
| **Deployment** | Railway | Laravel-compatible host, supports persistent server and Redis queues |
| **Environment** | Persistent server | Required for Laravel queues and background jobs |

---

### Architecture Notes

- **Notifications** are fired by background jobs (Laravel queues) that watch `shop_events` and `google_reviews` — they are not user-generated actions.
- **Deduplication rule** — `shop_events` deduplicates by `session_id` within a 30-minute window. Same session scanning a QR multiple times within 30 minutes counts as one event. Enforced at the backend before insert.
- **`google_place_id`** has a UNIQUE constraint on the `shops` table to prevent two shops linking to the same Google Place and causing duplicate review fetches.
- **`plans` table** is stubbed now but inactive. The `user_plans` pivot table is also stubbed alongside it so no schema migration is needed when paid features go live.
- **Soft deletes** — `users` and `shops` use Laravel's `SoftDeletes` trait. Deleted records are retained with a `deleted_at` timestamp and excluded from all normal queries automatically.
- **Source vs. medium** — `shop_events.source` captures the top-level channel (qr, direct, search, shared_link). `shop_events.medium` captures the specific platform (whatsapp, sms, email, instagram, etc.) as a plain `VARCHAR` so new channels never require an enum migration.
- **Google API cadence** — Fetch frequency is configured via `system_settings`. Recommended defaults: reviews every 6 hours, rating snapshots every 24 hours. All fetch attempts are logged in `google_fetch_log`. When a fetch fails or is rate-limited, the client dashboard displays the last successful rating from `google_rating_snapshots` with a visible "last updated" timestamp.
- **Rate limiting (QR/link flow)** — The public redirect endpoint is protected by IP-based rate limiting (Laravel's built-in throttle middleware) and token-based validation on `qr_token`. This prevents bots or competitors from artificially inflating scan counts beyond what the 30-minute deduplication window already blocks.
- **`google_reviews` edit tracking** — On each fetch, if a review's body or rating has changed for an existing `google_review_id`, the row is updated and `updated_at` is set. New reviews are inserted. Deleted reviews are retained for historical reference.

## ReviewBoost — Engineering Standards & Deep Implementation Plan

---

### 1. Project Setup & Configuration

#### Laravel Project Init

```bash
laravel new reviewboost --git --pest
cd reviewboost
```

#### Required Packages

```bash
# Core
composer require livewire/livewire
composer require livewire/flux
composer require spatie/laravel-permission
composer require spatie/laravel-activitylog
composer require spatie/laravel-sluggable
composer require spatie/laravel-medialibrary
composer require spatie/laravel-query-builder

# Google / QR
composer require google/apiclient
composer require simplesoftwareio/simple-qrcode

# Redis / Queue
composer require predis/predis

# Dev tools
composer require --dev laravel/telescope
composer require --dev barryvdh/laravel-debugbar
composer require --dev larastan/larastan
composer require --dev pestphp/pest-plugin-livewire
```

#### `.env` Structure

```
APP_NAME=ReviewBoost
APP_ENV=production
APP_DEBUG=false
APP_URL=https://reviewboost.app

DB_CONNECTION=pgsql
DB_HOST=
DB_PORT=5432
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

REDIS_HOST=
REDIS_PASSWORD=
REDIS_PORT=6379

QUEUE_CONNECTION=redis
CACHE_DRIVER=redis
SESSION_DRIVER=redis

SUPABASE_URL=
SUPABASE_KEY=
SUPABASE_STORAGE_BUCKET=reviewboost

GOOGLE_PLACES_API_KEY=
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=

RESEND_API_KEY=

PAYMONGO_SECRET_KEY=
PAYMONGO_PUBLIC_KEY=
```

---

### 2. Folder Structure Standards

```
app/
├── Actions/                  # Single-purpose action classes
│   ├── Shops/
│   │   ├── CreateShop.php
│   │   ├── UpdateShop.php
│   │   └── SuspendShop.php
│   ├── Reviews/
│   │   └── SyncGoogleReviews.php
│   └── QR/
│       └── RecordEngagement.php
│
├── Console/
│   └── Commands/
│       ├── FetchGoogleReviews.php
│       └── FetchGoogleRatings.php
│
├── DTOs/                     # Data Transfer Objects
│   ├── ShopData.php
│   ├── ReviewData.php
│   └── EngagementData.php
│
├── Enums/
│   ├── UserRole.php
│   ├── ShopStatus.php
│   ├── EventType.php
│   ├── EventSource.php
│   ├── FetchStatus.php
│   └── NotificationType.php
│
├── Events/
│   ├── ShopEngagementRecorded.php
│   └── GoogleReviewSynced.php
│
├── Exceptions/
│   ├── GoogleApiException.php
│   └── ShopNotFoundException.php
│
├── Http/
│   ├── Controllers/
│   │   ├── Public/
│   │   │   ├── ShopController.php
│   │   │   └── QrRedirectController.php
│   │   ├── Client/
│   │   └── Admin/
│   ├── Middleware/
│   │   ├── EnsureShopBelongsToUser.php
│   │   └── ThrottleQrRedirect.php
│   └── Requests/
│       ├── CreateShopRequest.php
│       └── UpdateShopRequest.php
│
├── Jobs/
│   ├── FetchShopReviews.php
│   ├── FetchShopRating.php
│   └── SendReviewNotification.php
│
├── Listeners/
│   ├── NotifyOnNewReview.php
│   └── CheckQrMilestone.php
│
├── Livewire/
│   ├── Client/
│   │   ├── ShopDashboard.php
│   │   ├── ReviewList.php
│   │   └── AnalyticsDashboard.php
│   ├── Admin/
│   │   ├── ShopManager.php
│   │   └── ClientManager.php
│   └── Public/
│       └── ShopSearch.php
│
├── Models/
├── Observers/
│   └── ShopObserver.php
├── Policies/
│   ├── ShopPolicy.php
│   └── ReviewPolicy.php
├── Repositories/             # Optional — if query logic grows complex
│   └── ShopRepository.php
└── Services/
    ├── GooglePlacesService.php
    ├── QrService.php
    └── EngagementService.php
```

---

### 3. Enum Standards

All enums are backed PHP 8.1+ enums, not plain strings.

```php
// app/Enums/ShopStatus.php
namespace App\Enums;

enum ShopStatus: string
{
    case Draft     = 'draft';
    case Active    = 'active';
    case Hidden    = 'hidden';
    case Suspended = 'suspended';

    public function label(): string
    {
        return match($this) {
            self::Draft     => 'Draft',
            self::Active    => 'Active',
            self::Hidden    => 'Hidden',
            self::Suspended => 'Suspended',
        };
    }

    public function isPublic(): bool
    {
        return $this === self::Active;
    }
}
```

```php
// app/Enums/EventSource.php
namespace App\Enums;

enum EventSource: string
{
    case QR         = 'qr';
    case Direct     = 'direct';
    case Search     = 'search';
    case SharedLink = 'shared_link';
}
```

---

### 4. Model Standards

Every model follows this structure:

```php
// app/Models/Shop.php
namespace App\Models;

use App\Enums\ShopStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Shop extends Model
{
    use HasFactory, SoftDeletes, HasSlug;

    protected $fillable = [
        'user_id',
        'category_id',
        'name',
        'slug',
        'description',
        'overview',
        'about',
        'address',
        'google_maps_url',
        'website_url',
        'cover_photo',
        'qr_token',
        'google_review_url',
        'google_place_id',
        'status',
    ];

    protected $casts = [
        'status' => ShopStatus::class,
    ];

    // ─── Slug ────────────────────────────────────────────
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    // ─── Scopes ──────────────────────────────────────────
    public function scopeActive($query)
    {
        return $query->where('status', ShopStatus::Active);
    }

    public function scopeVisibleToPublic($query)
    {
        return $query->where('status', ShopStatus::Active);
    }

    // ─── Relations ───────────────────────────────────────
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ShopCategory::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ShopPhoto::class)->orderBy('order');
    }

    public function hours(): HasMany
    {
        return $this->hasMany(ShopHour::class)->orderBy('day_of_week');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShopItem::class)->orderBy('order');
    }

    public function events(): HasMany
    {
        return $this->hasMany(ShopEvent::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(GoogleReview::class)->latest('reviewed_at');
    }

    public function ratingSnapshots(): HasMany
    {
        return $this->hasMany(GoogleRatingSnapshot::class)->latest('fetched_at');
    }

    public function fetchLogs(): HasMany
    {
        return $this->hasMany(GoogleFetchLog::class)->latest('fetched_at');
    }

    // ─── Helpers ─────────────────────────────────────────
    public function latestRating(): ?GoogleRatingSnapshot
    {
        return $this->ratingSnapshots()->first();
    }

    public function isOwnedBy(User $user): bool
    {
        return $this->user_id === $user->id;
    }
}
```

---

### 5. Migration Standards

Each migration is one table, one concern.

```php
// database/migrations/xxxx_create_shop_events_table.php
Schema::create('shop_events', function (Blueprint $table) {
    $table->id();
    $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
    $table->string('event_type');        // backed by EventType enum
    $table->string('source');            // backed by EventSource enum
    $table->string('medium', 50)->nullable();
    $table->string('session_id', 255);
    $table->string('ip_address', 45);   // 45 supports IPv6
    $table->text('user_agent')->nullable();
    $table->timestamp('created_at');

    // Indexes for analytics queries
    $table->index(['shop_id', 'event_type', 'created_at']);
    $table->index(['shop_id', 'source', 'created_at']);
    $table->index(['session_id', 'created_at']);
});
```

#### Index Rules

- Every FK column gets an index automatically via `foreignId()`
- Add composite indexes on any column pair used together in `WHERE` or `GROUP BY`
- `shop_events` and `google_reviews` get the most indexes — they are the most queried
- Never index `TEXT` columns

---

### 6. Action Classes

Business logic lives in Actions, not controllers, not models.

```php
// app/Actions/QR/RecordEngagement.php
namespace App\Actions\QR;

use App\DTOs\EngagementData;
use App\Enums\EventType;
use App\Models\Shop;
use App\Models\ShopEvent;
use Illuminate\Support\Facades\Cache;

class RecordEngagement
{
    public function execute(Shop $shop, EngagementData $data): void
    {
        if ($this->isDuplicate($shop, $data)) {
            return;
        }

        ShopEvent::create([
            'shop_id'    => $shop->id,
            'event_type' => $data->eventType,
            'source'     => $data->source,
            'medium'     => $data->medium,
            'session_id' => $data->sessionId,
            'ip_address' => $data->ipAddress,
            'user_agent' => $data->userAgent,
        ]);

        $this->cacheSession($shop, $data);
    }

    private function isDuplicate(Shop $shop, EngagementData $data): bool
    {
        $key = $this->cacheKey($shop, $data);
        return Cache::has($key);
    }

    private function cacheSession(Shop $shop, EngagementData $data): void
    {
        $key = $this->cacheKey($shop, $data);
        Cache::put($key, true, now()->addMinutes(30));
    }

    private function cacheKey(Shop $shop, EngagementData $data): string
    {
        return "engagement:{$shop->id}:{$data->sessionId}:{$data->eventType->value}";
    }
}
```

---

### 7. Service Classes

External API calls live in Services only.

```php
// app/Services/GooglePlacesService.php
namespace App\Services;

use App\Enums\FetchStatus;
use App\Models\GoogleFetchLog;
use App\Models\Shop;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GooglePlacesService
{
    private string $apiKey;
    private string $baseUrl = 'https://maps.googleapis.com/maps/api/place';

    public function __construct()
    {
        $this->apiKey = config('services.google.places_api_key');
    }

    public function fetchReviews(Shop $shop): array
    {
        try {
            $response = Http::timeout(10)->get("{$this->baseUrl}/details/json", [
                'place_id' => $shop->google_place_id,
                'fields'   => 'reviews,rating,user_ratings_total',
                'key'      => $this->apiKey,
            ]);

            if (! $response->successful()) {
                $this->logFetch($shop, FetchStatus::Failed, error: 'HTTP ' . $response->status());
                return [];
            }

            $data = $response->json('result', []);

            $this->logFetch($shop, FetchStatus::Success, count($data['reviews'] ?? []));

            return $data;

        } catch (Exception $e) {
            Log::error('Google Places fetch failed', [
                'shop_id' => $shop->id,
                'error'   => $e->getMessage(),
            ]);

            $this->logFetch($shop, FetchStatus::Failed, error: $e->getMessage());

            return [];
        }
    }

    private function logFetch(
        Shop $shop,
        FetchStatus $status,
        int $reviewsFetched = 0,
        ?string $error = null
    ): void {
        GoogleFetchLog::create([
            'shop_id'         => $shop->id,
            'fetch_type'      => 'reviews',
            'status'          => $status,
            'reviews_fetched' => $reviewsFetched,
            'error_message'   => $error,
            'fetched_at'      => now(),
        ]);
    }
}
```

---

### 8. Job Standards

```php
// app/Jobs/FetchShopReviews.php
namespace App\Jobs;

use App\Actions\Reviews\SyncGoogleReviews;
use App\Models\Shop;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class FetchShopReviews implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60;      // retry after 60 seconds
    public int $timeout = 30;

    public function __construct(public readonly Shop $shop) {}

    public function handle(SyncGoogleReviews $action): void
    {
        $action->execute($this->shop);
    }

    public function failed(\Throwable $e): void
    {
        \Log::error("FetchShopReviews failed for shop {$this->shop->id}: {$e->getMessage()}");
    }
}
```

#### Queue Configuration

```php
// config/queue.php — use separate queues by priority
'connections' => [
    'redis' => [
        'driver'     => 'redis',
        'connection' => 'default',
        'queue'      => ['critical', 'default', 'low'],
        'retry_after' => 90,
    ],
]
```

```php
// Dispatch to correct queue
FetchShopReviews::dispatch($shop)->onQueue('low');
SendReviewNotification::dispatch($notification)->onQueue('critical');
```

---

### 9. Controller Standards

Controllers are thin. One action per method. All logic delegated.

```php
// app/Http/Controllers/Public/QrRedirectController.php
namespace App\Http\Controllers\Public;

use App\Actions\QR\RecordEngagement;
use App\DTOs\EngagementData;
use App\Enums\EventSource;
use App\Enums\EventType;
use App\Http\Controllers\Controller;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class QrRedirectController extends Controller
{
    public function __invoke(Request $request, string $token): RedirectResponse
    {
        $shop = Shop::where('qr_token', $token)
            ->active()
            ->firstOrFail();

        app(RecordEngagement::class)->execute(
            shop: $shop,
            data: EngagementData::fromRequest($request, EventType::QrScan, EventSource::QR)
        );

        return redirect()->away($shop->google_review_url);
    }
}
```

---

### 10. Route Standards

```php
// routes/web.php — grouped and named consistently

// Public
Route::prefix('/')->name('public.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/shops', [ShopController::class, 'index'])->name('shops.index');
    Route::get('/shops/{shop:slug}', [ShopController::class, 'show'])->name('shops.show');
    Route::get('/r/{token}', QrRedirectController::class)
        ->middleware('throttle:qr-redirect')
        ->name('qr.redirect');
});

// Client
Route::prefix('dashboard')->name('client.')->middleware(['auth', 'verified', 'role:client'])->group(function () {
    Route::get('/', DashboardController::class)->name('home');
    Route::resource('shops', ShopController::class);
    Route::get('shops/{shop}/analytics', AnalyticsController::class)->name('shops.analytics');
    Route::get('shops/{shop}/reviews', ReviewController::class)->name('shops.reviews');
});

// Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', AdminDashboardController::class)->name('home');
    Route::resource('clients', ClientController::class)->only(['index', 'show', 'destroy']);
    Route::resource('shops', AdminShopController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::patch('shops/{shop}/status', ShopStatusController::class)->name('shops.status');
});
```

#### Rate Limiting

```php
// app/Providers/AppServiceProvider.php
RateLimiter::for('qr-redirect', function (Request $request) {
    return Limit::perMinute(20)->by($request->ip());
});
```

---

### 11. Policy Standards

```php
// app/Policies/ShopPolicy.php
namespace App\Policies;

use App\Models\Shop;
use App\Models\User;

class ShopPolicy
{
    public function view(User $user, Shop $shop): bool
    {
        return $user->id === $shop->user_id;
    }

    public function update(User $user, Shop $shop): bool
    {
        return $user->id === $shop->user_id;
    }

    public function delete(User $user, Shop $shop): bool
    {
        return $user->id === $shop->user_id;
    }
}
```

Always gate in controller or Livewire component:

```php
$this->authorize('update', $shop);
```

---

### 12. DTO Standards

```php
// app/DTOs/EngagementData.php
namespace App\DTOs;

use App\Enums\EventSource;
use App\Enums\EventType;
use Illuminate\Http\Request;

final readonly class EngagementData
{
    public function __construct(
        public EventType   $eventType,
        public EventSource $source,
        public ?string     $medium,
        public string      $sessionId,
        public string      $ipAddress,
        public ?string     $userAgent,
    ) {}

    public static function fromRequest(
        Request     $request,
        EventType   $eventType,
        EventSource $source,
    ): self {
        return new self(
            eventType: $eventType,
            source:    $source,
            medium:    $request->query('medium'),
            sessionId: $request->session()->getId(),
            ipAddress: $request->ip(),
            userAgent: $request->userAgent(),
        );
    }
}
```

---

### 13. Scheduled Commands

```php
// app/Console/Kernel.php
protected function schedule(Schedule $schedule): void
{
    // Fetch reviews every 6 hours per active shop
    $schedule->command('reviews:fetch')
        ->everySixHours()
        ->withoutOverlapping()
        ->onQueue('low');

    // Fetch rating snapshots every 24 hours
    $schedule->command('ratings:fetch')
        ->daily()
        ->withoutOverlapping()
        ->onQueue('low');
}
```

```php
// app/Console/Commands/FetchGoogleReviews.php
public function handle(): void
{
    Shop::active()
        ->whereNotNull('google_place_id')
        ->chunkById(50, function ($shops) {
            foreach ($shops as $shop) {
                FetchShopReviews::dispatch($shop)->onQueue('low');
            }
        });

    $this->info('Review fetch jobs dispatched.');
}
```

---

### 14. Testing Standards

Use Pest. Every feature has a test. Every action has a unit test.

```php
// tests/Feature/QR/QrRedirectTest.php
use App\Models\Shop;
use App\Models\ShopEvent;

it('records a qr scan and redirects to google review url', function () {
    $shop = Shop::factory()->active()->create([
        'qr_token'          => 'abc123',
        'google_review_url' => 'https://g.page/review',
    ]);

    $response = $this->get("/r/abc123");

    $response->assertRedirect('https://g.page/review');

    expect(ShopEvent::count())->toBe(1);
    expect(ShopEvent::first())
        ->shop_id->toBe($shop->id)
        ->event_type->toBe('qr_scan')
        ->source->toBe('qr');
});

it('deduplicates scans within 30 minutes from the same session', function () {
    $shop = Shop::factory()->active()->create(['qr_token' => 'abc123']);

    $this->withSession(['_token' => 'session-xyz'])
        ->get("/r/abc123");

    $this->withSession(['_token' => 'session-xyz'])
        ->get("/r/abc123");

    expect(ShopEvent::count())->toBe(1);
});

it('returns 404 for an inactive shop', function () {
    Shop::factory()->create([
        'qr_token' => 'inactive',
        'status'   => 'suspended',
    ]);

    $this->get("/r/inactive")->assertNotFound();
});
```

---

### 15. Code Style & Static Analysis

```bash
# phpstan — larastan, level 6 minimum
./vendor/bin/phpstan analyse --level=6

# pint — Laravel's opinionated formatter
./vendor/bin/pint

# run all tests
./vendor/bin/pest --parallel
```

#### `phpstan.neon`

```
includes:
    - vendor/larastan/larastan/extension.neon

parameters:
    level: 6
    paths:
        - app
    ignoreErrors:
        - '#Call to an undefined method Illuminate\\Database\\Eloquent\\Builder#'
```

---

### 16. Git & Branching Standards

```
main          — production only, never commit directly
staging       — pre-production QA
develop       — integration branch

Feature branches:
  feature/phase-1-auth
  feature/qr-redirect-flow
  feature/google-reviews-sync
  fix/session-deduplication
  chore/add-fetch-log-indexes
```

#### Commit Format (Conventional Commits)

```
feat: add QR redirect endpoint with rate limiting
fix: deduplicate shop events within 30-minute window
chore: add composite index on shop_events
refactor: extract engagement logic into Action class
test: add QR redirect feature tests
```

---

### 17. Environment Checklist Before Launch

```
[ ] APP_DEBUG=false in production
[ ] All queues running and monitored (Laravel Horizon recommended)
[ ] Redis persistence enabled on Upstash
[ ] Supabase row-level security reviewed
[ ] Google Places API key restricted to server IP only
[ ] Rate limiter confirmed active on /r/{token} route
[ ] Soft delete scopes confirmed on all public queries
[ ] Telescope disabled or access-restricted in production
[ ] Resend domain verified and sending confirmed
[ ] Railway health check endpoint configured
[ ] DB backups enabled on Supabase
```

#### Overview

Build in 5 phases. Each phase is independently deployable. No phase requires the next to function.

---

#### Phase 1 — Foundation

**Estimated time: 2–3 weeks**

**Goal:** App runs, users can register, shops can be created.

1. Laravel 13 project setup — auth, routing, middleware
2. Supabase PostgreSQL connection configured
3. Run migrations for all 17 tables
4. Upstash Redis connected — cache and session driver set
5. Basic user auth — register, login, logout, email verification
6. Client dashboard shell — empty but navigable
7. Admin dashboard shell — empty but navigable
8. Shop creation flow — name, category, description, address, status
9. Shop categories seeded
10. Supabase Storage connected — photo upload working
11. Railway deployment configured — env vars, persistent server confirmed

**Done when:** A client can register, create a shop, and upload a photo. Admin can log in and see the shop.

---

#### Phase 2 — Public Face & QR Flow

**Estimated time: 2 weeks**

**Goal:** Public can browse shops. QR scanning and redirect tracking works.

1. Public landing page — browse and search shops
2. Shop profile page — all details visible (hours, items, photos, offers)
3. QR token generation per shop on creation
4. QR code download and print view for client
5. Shareable link generation per shop
6. Public redirect endpoint — validates `qr_token`, records `shop_events` row, redirects to Google Review URL
7. Rate limiting on redirect endpoint — IP throttle via Laravel middleware
8. 30-minute session deduplication logic on `shop_events` insert
9. `source` and `medium` captured on every event
10. Profile view tracking — `profile_view` event recorded on shop page load

**Done when:** A customer can scan a QR, get redirected to Google Reviews, and the event is recorded correctly with source and deduplication applied.

---

#### Phase 3 — Google Integration & Reviews

**Estimated time: 2–3 weeks**

**Goal:** Reviews and ratings are pulled from Google and displayed to clients.

1. Google Places API credentials configured
2. Laravel Queue worker running on Railway
3. Scheduled job — fetch reviews per shop every 6 hours, log to `google_fetch_log`
4. Scheduled job — fetch rating snapshot per shop every 24 hours, store in `google_rating_snapshots`
5. On fetch — insert new reviews into `google_reviews`, update changed reviews, retain deleted reviews
6. Client review dashboard — list all reviews, sort and filter working
7. Star breakdown display — 5★ to 1★ counts
8. Rating trend chart — pulled from `google_rating_snapshots`
9. Fallback display — if latest fetch failed, show last known rating with "last updated" label
10. `google_fetch_log` visible to admin for monitoring

**Done when:** Client can see their Google reviews in the dashboard, sorted and filtered, with rating trend over time.

---

#### Phase 4 — Analytics & Notifications

**Estimated time: 2 weeks**

**Goal:** Clients have a full analytics view. Notifications fire correctly.

1. Client analytics dashboard
    - Total profile views, QR scans, redirects, link clicks
    - Traffic source breakdown (QR, direct, search, shared link)
    - Medium breakdown (WhatsApp, SMS, email)
    - Weekly and monthly engagement trend
2. Google rating trend display (from snapshots)
3. Admin platform analytics
    - Totals across all shops
    - Most active shops leaderboard
    - Platform-wide traffic source breakdown
4. Notification background job — new review triggers `new_review` notification
5. Notification background job — QR scan milestone (100, 500, 1000) triggers `qr_milestone` notification
6. Notification bell in client dashboard — unread count, mark as read, `read_at` timestamp set
7. Email notification via Resend — new review alert

**Done when:** Client sees accurate analytics and receives a notification when a new Google review comes in.

---

#### Phase 5 — Admin Controls & Polish

**Estimated time: 2 weeks**

**Goal:** Admin can fully manage the platform. App is production-ready.

1. Admin — full client list with approve, suspend, reactivate, soft delete
2. Admin — full shop list with approve, reject, suspend, soft delete, force visibility override
3. Admin — review list across all shops
4. Admin — `admin_actions` logged on every action
5. Admin — `audit_trail` visible and filterable
6. Admin — manage shop categories
7. Admin — `system_settings` editor (fetch cadence, rate limit config, etc.)
8. Client — shop preview mode (see shop as public sees it)
9. Client — edit all shop details, reorder photos, manage items and offers
10. Full soft delete behaviour confirmed — suspended/deleted records excluded from all public queries
11. End-to-end QA across all three customer types (walk-in, new, past)
12. Performance check — analytics queries cached via Redis where needed

**Done when:** Admin can manage everything. No raw database access needed for any operational task.

---

#### Post-Launch — v2 Candidates

These are explicitly out of scope for v1 but should be designed for:

- **Facebook Reviews** — Graph API integration as second review source
- **Paid plans** — activate `plans` and `user_plans`, build PayMongo webhook flow
- **Google Business Profile import** — auto-populate shop from Google listing
- **2FA for clients** — especially for multi-shop accounts
- **Data retention policy** — archive or purge old `shop_events` rows on a schedule
- **Featured / promoted shops** — monetisation layer on top of existing category and search

#### Overview

Build in 5 phases. Each phase is independently deployable. No phase requires the next to function.

---

#### Phase 1 — Foundation

**Estimated time: 2–3 weeks**

**Goal:** App runs, users can register, shops can be created.

1. Laravel 13 project setup — auth, routing, middleware
2. Supabase PostgreSQL connection configured
3. Run migrations for all 17 tables
4. Upstash Redis connected — cache and session driver set
5. Basic user auth — register, login, logout, email verification
6. Client dashboard shell — empty but navigable
7. Admin dashboard shell — empty but navigable
8. Shop creation flow — name, category, description, address, status
9. Shop categories seeded
10. Supabase Storage connected — photo upload working
11. Railway deployment configured — env vars, persistent server confirmed

**Done when:** A client can register, create a shop, and upload a photo. Admin can log in and see the shop.

---

#### Phase 2 — Public Face & QR Flow

**Estimated time: 2 weeks**

**Goal:** Public can browse shops. QR scanning and redirect tracking works.

1. Public landing page — browse and search shops
2. Shop profile page — all details visible (hours, items, photos, offers)
3. QR token generation per shop on creation
4. QR code download and print view for client
5. Shareable link generation per shop
6. Public redirect endpoint — validates `qr_token`, records `shop_events` row, redirects to Google Review URL
7. Rate limiting on redirect endpoint — IP throttle via Laravel middleware
8. 30-minute session deduplication logic on `shop_events` insert
9. `source` and `medium` captured on every event
10. Profile view tracking — `profile_view` event recorded on shop page load

**Done when:** A customer can scan a QR, get redirected to Google Reviews, and the event is recorded correctly with source and deduplication applied.

---

#### Phase 3 — Google Integration & Reviews

**Estimated time: 2–3 weeks**

**Goal:** Reviews and ratings are pulled from Google and displayed to clients.

1. Google Places API credentials configured
2. Laravel Queue worker running on Railway
3. Scheduled job — fetch reviews per shop every 6 hours, log to `google_fetch_log`
4. Scheduled job — fetch rating snapshot per shop every 24 hours, store in `google_rating_snapshots`
5. On fetch — insert new reviews into `google_reviews`, update changed reviews, retain deleted reviews
6. Client review dashboard — list all reviews, sort and filter working
7. Star breakdown display — 5★ to 1★ counts
8. Rating trend chart — pulled from `google_rating_snapshots`
9. Fallback display — if latest fetch failed, show last known rating with "last updated" label
10. `google_fetch_log` visible to admin for monitoring

**Done when:** Client can see their Google reviews in the dashboard, sorted and filtered, with rating trend over time.

---

#### Phase 4 — Analytics & Notifications

**Estimated time: 2 weeks**

**Goal:** Clients have a full analytics view. Notifications fire correctly.

1. Client analytics dashboard
    - Total profile views, QR scans, redirects, link clicks
    - Traffic source breakdown (QR, direct, search, shared link)
    - Medium breakdown (WhatsApp, SMS, email)
    - Weekly and monthly engagement trend
2. Google rating trend display (from snapshots)
3. Admin platform analytics
    - Totals across all shops
    - Most active shops leaderboard
    - Platform-wide traffic source breakdown
4. Notification background job — new review triggers `new_review` notification
5. Notification background job — QR scan milestone (100, 500, 1000) triggers `qr_milestone` notification
6. Notification bell in client dashboard — unread count, mark as read, `read_at` timestamp set
7. Email notification via Resend — new review alert

**Done when:** Client sees accurate analytics and receives a notification when a new Google review comes in.

---

#### Phase 5 — Admin Controls & Polish

**Estimated time: 2 weeks**

**Goal:** Admin can fully manage the platform. App is production-ready.

1. Admin — full client list with approve, suspend, reactivate, soft delete
2. Admin — full shop list with approve, reject, suspend, soft delete, force visibility override
3. Admin — review list across all shops
4. Admin — `admin_actions` logged on every action
5. Admin — `audit_trail` visible and filterable
6. Admin — manage shop categories
7. Admin — `system_settings` editor (fetch cadence, rate limit config, etc.)
8. Client — shop preview mode (see shop as public sees it)
9. Client — edit all shop details, reorder photos, manage items and offers
10. Full soft delete behaviour confirmed — suspended/deleted records excluded from all public queries
11. End-to-end QA across all three customer types (walk-in, new, past)
12. Performance check — analytics queries cached via Redis where needed

**Done when:** Admin can manage everything. No raw database access needed for any operational task.

---

#### Post-Launch — v2 Candidates

These are explicitly out of scope for v1 but should be designed for:

- **Facebook Reviews** — Graph API integration as second review source
- **Paid plans** — activate `plans` and `user_plans`, build PayMongo webhook flow
- **2FA for clients** — especially for multi-shop accounts
- **Data retention policy** — archive or purge old `shop_events` rows on a schedule
- **Featured / promoted shops** — monetisation layer on top of existing category and search

Notes

```php
// Bad - N+1 in a shop 
listShop::all() 
// then each card hits DB for rating, photos, category// 
//Good - eager load everything the view 
needsShop::with(['category', 'photos', 'ratingSnapshots' => fn($q) => $q->latest()->limit(1)])    ->active()    ->paginate(20);
```

### Public Pages

---

```
/                          Landing page
/shops                     Browse all shops
/shops/{slug}              Shop profile page
/r/{token}                 QR redirect (no UI — just records and redirects)
```

---

### Auth Pages

```
/register                  Register
/login                     Login
/forgot-password           Forgot password
/reset-password/{token}    Reset password
/email/verify              Email verification notice
/email/verify/{id}/{hash}  Email verification link
```

---

### Client Pages

```
/dashboard                         Home — stats snapshot, recent reviews
/dashboard/shops                   My shops list → create shop modal
/dashboard/shops/{shop}            Shop management hub
                                   ├── Edit details modal
                                   ├── Photos tab → upload/reorder/delete modal
                                   ├── Hours tab → edit hours modal
                                   ├── Items tab → add/edit/delete item modal
                                   ├── Offers tab → add/edit/delete offer modal
                                   └── QR tab → download/share panel
/dashboard/shops/{shop}/reviews    Reviews dashboard → filter/sort inline
/dashboard/shops/{shop}/analytics  Analytics dashboard
/dashboard/notifications           Notifications list → mark read inline
/dashboard/profile                 Profile & account settings → edit via modal
```

---

### Admin Pages

```
/admin                             Admin dashboard
/admin/clients                     Clients list
                                   ├── View client modal
                                   ├── Approve/suspend/delete modal
                                   └── View shops under client modal
/admin/shops                       All shops list
                                   ├── View shop modal
                                   ├── Approve/suspend/delete modal
                                   └── Override visibility modal
/admin/reviews                     All reviews across platform
/admin/analytics                   Platform-wide analytics
/admin/categories                  Categories → add/edit/delete via modal
/admin/settings                    System settings → edit inline or modal
/admin/audit-log                   Audit trail
/admin/fetch-log                   Google API fetch log
```

---

### Total

| Section | Count |
| --- | --- |
| Public | 4 |
| Auth | 6 |
| Client | 6 |
| Admin | 9 |
| **Total** | **25** |