<?php

namespace App\Support;

use App\Models\Shop;
use Illuminate\Support\Facades\Cache;

class ShopCache
{
    public static function publicCatalogVersion(): int
    {
        return (int) Cache::get('public:catalog:version', 1);
    }

    public static function shopPublicVersion(Shop $shop): string
    {
        $updatedAt = $shop->updated_at?->timestamp ?? 0;
        $seq = (int) Cache::get("shop:{$shop->id}:public_version", 1);

        return "{$updatedAt}:{$seq}";
    }

    public static function shopClientVersion(Shop $shop): string
    {
        $public = self::shopPublicVersion($shop);
        $clientSeq = (int) Cache::get("shop:{$shop->id}:client_version", 1);

        return "{$public}:{$clientSeq}";
    }

    public static function publicShowKey(Shop $shop): string
    {
        return "shop:{$shop->id}:public:html:v".self::shopPublicVersion($shop);
    }

    public static function clientKey(Shop $shop): string
    {
        return "shop:{$shop->id}:client:meta:v".self::shopClientVersion($shop);
    }

    public static function invalidateShop(?int $shopId, bool $affectsPublicCatalog = true): void
    {
        if ($shopId) {
            self::bumpCounter("shop:{$shopId}:client_version");

            if ($affectsPublicCatalog) {
                self::bumpCounter("shop:{$shopId}:public_version");
            }
        }

        if ($affectsPublicCatalog) {
            self::bumpCounter('public:catalog:version');
        }

        self::invalidateAdmin();
    }

    public static function invalidatePublicCatalog(): void
    {
        self::bumpCounter('public:catalog:version');
        self::invalidateAdmin();
    }

    public static function invalidateAdmin(): void
    {
        Cache::forget('admin:dashboard:counts');
        Cache::forget('admin:analytics:metrics');
    }

    private static function bumpCounter(string $key): void
    {
        if (! Cache::has($key)) {
            Cache::forever($key, 2);

            return;
        }

        Cache::increment($key);
    }
}
