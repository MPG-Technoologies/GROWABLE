<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\ShopCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function dashboard(Request $request): View
    {
        $shops = $request->user()->shops()
            ->select(['id', 'user_id'])
            ->withCount([
                'events as views_count' => fn ($query) => $query->where('event_type', 'profile_view'),
                'events as redirects_count' => fn ($query) => $query->where('event_type', 'google_redirect'),
            ])
            ->get();

        $stats = [
            'shops' => $shops->count(),
            'views' => (int) $shops->sum('views_count'),
            'redirects' => (int) $shops->sum('redirects_count'),
        ];

        return view('dashboard', compact('stats'));
    }

    public function shops(Request $request): View
    {
        $shops = $request->user()->shops()
            ->select(['id', 'user_id', 'category_id', 'country_id', 'city_id', 'name', 'slug', 'status', 'created_at'])
            ->with(['category', 'latestRating', 'city', 'country'])
            ->latest()
            ->get();

        return view('shops.index-dashboard', compact('shops'));
    }

    public function create(): View
    {
        $categories = ShopCategory::orderBy('name')->get();

        return view('shops.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:shop_categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'google_review_url' => ['nullable', 'url', 'max:500'],
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 2;
        while (Shop::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter++;
        }

        $shop = Shop::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'slug' => $slug,
            'qr_token' => Str::random(32),
            'status' => 'draft',
        ]);

        return redirect()->route('dashboard.shops.edit', $shop)
            ->with('status', 'Shop created successfully. Complete your shop setup.');
    }
}
