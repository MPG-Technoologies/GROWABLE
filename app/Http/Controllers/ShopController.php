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
            ->with(['category', 'latestRating'])
            ->latest()
            ->get();

        $stats = [
            'shops' => $shops->count(),
            'views' => $shops->sum(fn (Shop $shop) => $shop->events()->where('event_type', 'profile_view')->count()),
            'redirects' => $shops->sum(fn (Shop $shop) => $shop->events()->where('event_type', 'google_redirect')->count()),
        ];

        $categories = ShopCategory::orderBy('name')->get();

        return view('dashboard', compact('shops', 'stats', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:shop_categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'address' => ['nullable', 'string', 'max:255'],
            'google_review_url' => ['nullable', 'url', 'max:500'],
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 2;
        while (Shop::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter++;
        }

        Shop::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'slug' => $slug,
            'qr_token' => Str::random(32),
            'status' => 'draft',
        ]);

        return redirect()->route('dashboard')->with('status', 'Shop created successfully.');
    }
}
