<?php

namespace App\Http\Controllers;

use App\Actions\Shop\GenerateShopQr;
use App\Actions\Shop\PublishShop;
use App\Actions\Shop\ResolveShopLocation;
use App\Enums\Feature;
use App\Jobs\SendResendEmailJob;
use App\Models\Shop;
use App\Models\ShopCategory;
use App\Models\ShopCustomer;
use App\Support\ShopCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShopEditController extends Controller
{
    public function customers(Request $request, Shop $shop): RedirectResponse
    {
        abort_unless($shop->user_id === $request->user()->id, 403);

        return redirect()->route('dashboard.shops.client', ['shop' => $shop, 'tab' => 'customers']);
    }

    public function storeCustomer(Request $request, Shop $shop): RedirectResponse
    {
        abort_unless($shop->user_id === $request->user()->id, 403);
        abort_unless($shop->hasFeature(Feature::Customers), 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        do {
            $token = Str::lower(Str::random(32));
        } while (ShopCustomer::where('link_token', $token)->exists());

        $shop->customers()->create([...$data, 'link_token' => $token]);
        ShopCache::invalidateShop($shop->id, false);

        return redirect()->route('dashboard.shops.client', ['shop' => $shop, 'tab' => 'customers'])
            ->with('status', 'Customer added.');
    }

    public function sendCustomerLink(Request $request, Shop $shop, ShopCustomer $customer): RedirectResponse
    {
        abort_unless($shop->user_id === $request->user()->id, 403);
        abort_unless($shop->hasFeature(Feature::Customers), 403);
        abort_unless($customer->shop_id === $shop->id, 404);

        if ($customer->email && config('services.resend.key')) {
            $reviewUrl = route('review.redirect', [
                'token' => $shop->qr_token,
                'customerToken' => $customer->link_token,
            ]);

            SendResendEmailJob::dispatch(
                to: $customer->email,
                subject: "Share your feedback for {$shop->name}",
                html: 'Use this personalized link: '.$reviewUrl,
                text: 'Use this personalized link: '.$reviewUrl,
                metadata: [
                    'context' => 'customer_review_invite',
                    'shop_id' => $shop->id,
                    'customer_id' => $customer->id,
                ],
            );
        }

        $customer->update(['sent_at' => now()]);
        ShopCache::invalidateShop($shop->id, false);

        return back()->with('status', config('services.resend.key') ? 'Customer email queued.' : 'Customer link marked as sent (email provider not configured).');
    }

    public function customerQr(Request $request, Shop $shop, ShopCustomer $customer, GenerateShopQr $qr): StreamedResponse
    {
        abort_unless($shop->user_id === $request->user()->id, 403);
        abort_unless($shop->hasFeature(Feature::Customers), 403);
        abort_unless($customer->shop_id === $shop->id, 404);

        $url = route('review.redirect', ['token' => $shop->qr_token, 'customerToken' => $customer->link_token]);

        return response()->streamDownload(
            fn () => print ($qr->png($url)),
            Str::slug($customer->name).'-qr.png',
            ['Content-Type' => 'image/png'],
        );
    }

    public function publish(Request $request, Shop $shop, PublishShop $publish): RedirectResponse
    {
        abort_unless($shop->user_id === $request->user()->id, 403);

        if (! $publish->handle($shop)) {
            return back()->withErrors(['subscription' => 'This shop cannot be published. Payment or an available trial is required.']);
        }

        ShopCache::invalidateShop($shop->id, true);

        return back()->with('status', 'Shop published.');
    }

    public function client(Request $request, Shop $shop, GenerateShopQr $qr): View
    {
        abort_unless($shop->user_id === $request->user()->id, 403);

        $tabs = ['overview', 'usage', 'page-setup', 'utilities', 'customers', 'reviews', 'analytics', 'settings'];
        $tab = $request->string('tab')->toString();
        if (! in_array($tab, $tabs, true)) {
            $tab = 'overview';
        }

        $payload = Cache::remember(
            ShopCache::clientKey($shop),
            120,
            function () use ($shop, $qr): array {
                $loadedShop = Shop::query()
                    ->with([
                        'category',
                        'country',
                        'city',
                        'photos',
                        'items',
                        'offers',
                        'customers',
                        'latestRating',
                        'latestReview',
                        'subscription.plan',
                        'reviews' => fn ($query) => $query->orderByDesc('reviewed_at')->limit(5),
                    ])
                    ->withCount('reviews')
                    ->findOrFail($shop->id);

                $eventCounts = $loadedShop->events()
                    ->selectRaw('event_type, COUNT(*) as aggregate')
                    ->whereIn('event_type', ['profile_view', 'google_redirect', 'qr_scan'])
                    ->groupBy('event_type')
                    ->pluck('aggregate', 'event_type');

                $qrUrl = route('review.redirect', ['token' => $loadedShop->qr_token, 'source' => 'qr']);

                return [
                    'shop' => $loadedShop,
                    'qrSvg' => $qr->svg($qrUrl),
                    'stats' => [
                        'views' => (int) ($eventCounts['profile_view'] ?? 0),
                        'redirects' => (int) ($eventCounts['google_redirect'] ?? 0),
                        'scans' => (int) ($eventCounts['qr_scan'] ?? 0),
                        'reviews' => (int) $loadedShop->reviews_count,
                    ],
                ];
            },
        );

        $shop = $payload['shop'];
        $qrSvg = $payload['qrSvg'];
        $stats = $payload['stats'];

        $subscription = $shop->subscription;
        $subscriptionEnd = $subscription?->endsAt();
        $isTrial = $subscription && $subscription->trial_ends_at
            && (! $subscription->paid_until || $subscription->trial_ends_at->gt($subscription->paid_until));

        $categories = Cache::remember(
            'shop_categories:ordered',
            300,
            fn () => ShopCategory::orderBy('name')->get(),
        );
        $canAccessCustomers = $shop->hasFeature(Feature::Customers);
        $canAccessReviews = $shop->hasFeature(Feature::Reviews);
        $canAccessAnalytics = $shop->hasFeature(Feature::Analytics);

        return view('shops.client', compact(
            'shop',
            'qrSvg',
            'stats',
            'subscription',
            'subscriptionEnd',
            'isTrial',
            'tab',
            'tabs',
            'categories',
            'canAccessCustomers',
            'canAccessReviews',
            'canAccessAnalytics',
        ));
    }

    public function edit(Request $request, Shop $shop, GenerateShopQr $qr): View
    {
        abort_unless($shop->user_id === $request->user()->id, 403);

        $categories = ShopCategory::orderBy('name')->get();
        $qrUrl = route('review.redirect', ['token' => $shop->qr_token, 'source' => 'qr']);
        $qrSvg = $qr->svg($qrUrl);
        $scanCount = $shop->events()->where('event_type', 'qr_scan')->count();

        return view('shops.edit', compact('shop', 'categories', 'qrSvg', 'scanCount'));
    }

    public function downloadQr(Request $request, Shop $shop, GenerateShopQr $qr): StreamedResponse
    {
        abort_unless($shop->user_id === $request->user()->id, 403);
        $url = route('review.redirect', ['token' => $shop->qr_token, 'source' => 'qr']);

        return response()->streamDownload(
            fn () => print ($qr->png($url)),
            str($shop->slug)->slug().'-qr.png',
            ['Content-Type' => 'image/png'],
        );
    }

    public function update(Request $request, Shop $shop, ResolveShopLocation $resolve, PublishShop $publish): RedirectResponse
    {
        abort_unless($shop->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:shop_categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'google_review_url' => ['nullable', 'url', 'max:500'],
            'status' => ['nullable', 'in:draft,active'],
            'formatted_address' => ['nullable', 'string', 'max:500'],
            'country_code' => ['nullable', 'required_with:formatted_address', 'alpha', 'size:2'],
            'country_name' => ['nullable', 'required_with:formatted_address', 'string', 'max:100'],
            'city_name' => ['nullable', 'string', 'max:100'],
            'latitude' => ['nullable', 'required_with:formatted_address', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:formatted_address', 'numeric', 'between:-180,180'],
            'google_place_id' => ['nullable', 'string', 'max:255', Rule::unique('shops')->ignore($shop->id)],
            'google_maps_url' => ['nullable', 'url', 'max:500'],
        ]);

        $changes = [
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'description' => $data['description'] ?? null,
            'google_review_url' => $data['google_review_url'] ?? null,
        ];

        if (($data['status'] ?? null) === 'draft' && in_array($shop->status, ['draft', 'active'], true)) {
            $changes['status'] = 'draft';
        }

        if (($data['status'] ?? null) === 'active') {
            $shop->update($changes);
            if (! $publish->handle($shop)) {
                return redirect()->route('dashboard.shops.billing', $shop)
                    ->withErrors(['subscription' => 'Payment or trial required to publish.']);
            }

            return redirect()->route('dashboard.shops.client', $shop)->with('status', 'Shop published.');
        }

        if (! empty($data['formatted_address'])) {
            $changes += $resolve->handle($data);

            foreach (['google_place_id', 'google_maps_url'] as $field) {
                if (! empty($data[$field])) {
                    $changes[$field] = $data[$field];
                }
            }
        }

        $shop->update($changes);
        ShopCache::invalidateShop($shop->id, true);

        return redirect()->route('dashboard.shops.client', $shop)->with('status', 'Shop updated.');
    }
}
