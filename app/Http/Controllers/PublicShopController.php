<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\ShopCategory;
use App\Models\ShopEvent;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicShopController extends Controller
{
    public function landing(Request $request): View
    {
        $shops = Shop::active()
            ->with(['category', 'latestRating', 'latestReview', 'photos'])
            ->latest()
            ->limit(6)
            ->get();

        $categories = ShopCategory::withCount(['shops' => fn ($query) => $query->active()])->get();

        return view('welcome', compact('shops', 'categories'));
    }

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'rating' => ['nullable', 'in:4,4.5'],
        ]);

        $shops = Shop::active()
            ->with(['category', 'latestRating', 'photos'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($request->category, fn ($query, $category) => $query->whereHas(
                'category',
                fn ($categoryQuery) => $categoryQuery->where('slug', $category),
            ))
            ->when($validated['rating'] ?? null, fn ($query, $rating) => $query->whereHas(
                'latestRating',
                fn ($ratingQuery) => $ratingQuery->where('rating', '>=', $rating),
            ))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = ShopCategory::withCount(['shops' => fn ($query) => $query->active()])->get();

        return view('shops.index', compact('shops', 'categories'));
    }

    public function show(Shop $shop, Request $request): View
    {
        abort_unless($shop->status === 'active' && $shop->deleted_at === null, 404);

        $shop->load([
            'category',
            'photos',
            'items',
            'offers',
            'latestRating',
            'reviews' => fn ($query) => $query->orderByDesc('reviewed_at')->limit(6),
        ]);
        $shop->loadCount('reviews');

        $deduplicationKey = $request->session()->getId();
        $recent = ShopEvent::where('shop_id', $shop->id)
            ->where('event_type', 'profile_view')
            ->where('session_id', $deduplicationKey)
            ->where('created_at', '>=', now()->subMinutes(30))
            ->exists();

        if (! $recent) {
            ShopEvent::create([
                'shop_id' => $shop->id,
                'event_type' => 'profile_view',
                'source' => $request->query('source', 'direct'),
                'medium' => $request->query('medium'),
                'session_id' => $deduplicationKey,
                'ip_address' => (string) $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);
        }

        return view('shops.show', compact('shop'));
    }
}
