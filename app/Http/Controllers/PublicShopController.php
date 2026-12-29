<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\ShopCategory;
use App\Models\ShopEvent;
use App\Support\ShopCache;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class PublicShopController extends Controller
{
    public function landing(Request $request): Response
    {
        $version = ShopCache::publicCatalogVersion();

        $html = Cache::remember(
            "public:landing:html:v{$version}",
            120,
            function (): string {
                $shops = Shop::active()
                    ->with(['category', 'latestRating', 'latestReview', 'photos'])
                    ->latest()
                    ->limit(6)
                    ->get();

                $categories = ShopCategory::withCount(['shops' => fn ($query) => $query->active()])->get();

                return view('welcome', compact('shops', 'categories'))->render();
            },
        );

        return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    public function index(Request $request): Response
    {
        $validated = $request->validate([
            'rating' => ['nullable', 'in:4,4.5'],
        ]);

        $version = ShopCache::publicCatalogVersion();
        $queryState = [
            'search' => $request->query('search'),
            'category' => $request->query('category'),
            'rating' => $validated['rating'] ?? null,
            'page' => $request->integer('page', 1),
        ];
        $queryHash = md5(json_encode($queryState));
        $etag = sha1("public-shops:v{$version}:{$queryHash}");

        $probe = response('', 200)
            ->setEtag($etag, weak: true)
            ->header('Cache-Control', 'public, max-age=30, stale-while-revalidate=60');

        if ($probe->isNotModified($request)) {
            return $probe;
        }

        $html = Cache::remember(
            "public:shops:html:v{$version}:{$queryHash}",
            60,
            function () use ($queryState): string {
                $shops = Shop::active()
                    ->with(['category', 'latestRating', 'photos'])
                    ->when($queryState['search'], function ($query, $search) {
                        $query->where(function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('description', 'like', "%{$search}%")
                                ->orWhere('address', 'like', "%{$search}%")
                                ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', "%{$search}%"));
                        });
                    })
                    ->when($queryState['category'], fn ($query, $category) => $query->whereHas(
                        'category',
                        fn ($categoryQuery) => $categoryQuery->where('slug', $category),
                    ))
                    ->when($queryState['rating'], fn ($query, $rating) => $query->whereHas(
                        'latestRating',
                        fn ($ratingQuery) => $ratingQuery->where('rating', '>=', $rating),
                    ))
                    ->latest()
                    ->paginate(12)
                    ->withQueryString();

                $categories = ShopCategory::withCount(['shops' => fn ($query) => $query->active()])->get();

                return view('shops.index', compact('shops', 'categories'))->render();
            },
        );

        return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8'])
            ->setEtag($etag, weak: true)
            ->header('Cache-Control', 'public, max-age=30, stale-while-revalidate=60');
    }

    public function show(Shop $shop, Request $request): Response
    {
        abort_unless($shop->status === 'active' && $shop->deleted_at === null, 404);

        $cacheKey = ShopCache::publicShowKey($shop);
        $etag = sha1($cacheKey);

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

        $probe = response('', 200)
            ->setEtag($etag, weak: true)
            ->header('Cache-Control', 'public, max-age=60, stale-while-revalidate=120');

        if ($probe->isNotModified($request)) {
            return $probe;
        }

        $html = Cache::remember(
            $cacheKey,
            120,
            function () use ($shop): string {
                $loadedShop = Shop::query()
                    ->with([
                        'category',
                        'photos',
                        'items',
                        'offers',
                        'latestRating',
                        'reviews' => fn ($query) => $query->orderByDesc('reviewed_at')->limit(6),
                    ])
                    ->withCount('reviews')
                    ->findOrFail($shop->id);

                return view('shops.show', ['shop' => $loadedShop])->render();
            },
        );

        return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8'])
            ->setEtag($etag, weak: true)
            ->header('Cache-Control', 'public, max-age=60, stale-while-revalidate=120');
    }
}
