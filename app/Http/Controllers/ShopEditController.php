<?php

namespace App\Http\Controllers;

use App\Actions\Shop\ResolveShopLocation;
use App\Actions\Shop\GenerateShopQr;
use App\Actions\Shop\PublishShop;
use App\Enums\Feature;
use App\Models\ShopCustomer;
use App\Models\Shop;
use App\Models\ShopCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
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

        return redirect()->route('dashboard.shops.client', ['shop' => $shop, 'tab' => 'customers'])
            ->with('status', 'Customer added.');
    }

    public function sendCustomerLink(Request $request, Shop $shop, ShopCustomer $customer): RedirectResponse
    {
        abort_unless($shop->user_id === $request->user()->id, 403);
        abort_unless($shop->hasFeature(Feature::Customers), 403);
        abort_unless($customer->shop_id === $shop->id, 404);

        if ($customer->email && config('services.resend.key')) {
            Http::withToken(config('services.resend.key'))->post('https://api.resend.com/emails', [
                'from' => 'ReviewBoost <onboarding@resend.dev>',
                'to' => [$customer->email],
                'subject' => "Share your feedback for {$shop->name}",
                'html' => 'Use this personalized link: '.route('review.redirect', [
                    'token' => $shop->qr_token,
                    'customerToken' => $customer->link_token,
                ]),
            ]);
        }

        $customer->update(['sent_at' => now()]);

        return back()->with('status', config('services.resend.key') ? 'Customer email sent.' : 'Customer link marked as sent (email provider not configured).');
    }

    public function customerQr(Request $request, Shop $shop, ShopCustomer $customer, GenerateShopQr $qr): StreamedResponse
    {
        abort_unless($shop->user_id === $request->user()->id, 403);
        abort_unless($shop->hasFeature(Feature::Customers), 403);
        abort_unless($customer->shop_id === $shop->id, 404);

        $url = route('review.redirect', ['token' => $shop->qr_token, 'customerToken' => $customer->link_token]);

        return response()->streamDownload(
            fn () => print($qr->png($url)),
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

        return back()->with('status', 'Shop published.');
    }

    public function client(Request $request, Shop $shop, GenerateShopQr $qr): View
    {
        abort_unless($shop->user_id === $request->user()->id, 403);

        $shop->load([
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
        ]);
        $shop->load(['reviews' => fn ($query) => $query->orderByDesc('reviewed_at')->limit(5)]);

        $totalReviews = $shop->reviews()->count();
        $qrUrl = route('review.redirect', ['token' => $shop->qr_token, 'source' => 'qr']);
        $qrSvg = $qr->svg($qrUrl);

        $stats = [
            'views' => $shop->events()->where('event_type', 'profile_view')->count(),
            'redirects' => $shop->events()->where('event_type', 'google_redirect')->count(),
            'scans' => $shop->events()->where('event_type', 'qr_scan')->count(),
            'reviews' => $totalReviews,
        ];

        $subscription = $shop->subscription;
        $subscriptionEnd = $subscription?->endsAt();
        $isTrial = $subscription && $subscription->trial_ends_at
            && (! $subscription->paid_until || $subscription->trial_ends_at->gt($subscription->paid_until));

        $tabs = ['overview', 'usage', 'page-setup', 'utilities', 'customers', 'reviews', 'analytics', 'settings'];
        $tab = $request->string('tab')->toString();
        if (! in_array($tab, $tabs, true)) {
            $tab = 'overview';
        }

        $categories = ShopCategory::orderBy('name')->get();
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
            fn () => print($qr->png($url)),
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

        return redirect()->route('dashboard.shops.client', $shop)->with('status', 'Shop updated.');
    }
}
