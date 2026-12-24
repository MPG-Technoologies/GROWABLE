<?php

namespace App\Http\Controllers;

use App\Actions\Shop\ResolveShopLocation;
use App\Actions\Shop\GenerateShopQr;
use App\Models\Shop;
use App\Models\ShopCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShopEditController extends Controller
{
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
            'latestRating',
            'latestReview',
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

        return view('shops.client', compact('shop', 'qrSvg', 'stats'));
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

    public function update(Request $request, Shop $shop, ResolveShopLocation $resolve): RedirectResponse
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

        // Owners can only switch between draft and active.
        if (! empty($data['status']) && in_array($shop->status, ['draft', 'active'], true)) {
            $changes['status'] = $data['status'];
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

        return redirect()->route('dashboard')->with('status', 'Shop updated.');
    }
}
