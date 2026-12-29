<?php

namespace App\Models\Concerns;

use App\Support\ShopCache;
use Illuminate\Database\Eloquent\Model;

trait InvalidatesShopCache
{
    protected static function bootInvalidatesShopCache(): void
    {
        $flush = function (Model $model): void {
            $affectsPublicCatalog = property_exists($model, 'affectsPublicCatalogCache')
                ? (bool) $model->affectsPublicCatalogCache
                : true;

            ShopCache::invalidateShop($model->getAttribute('shop_id'), $affectsPublicCatalog);
        };

        static::saved($flush);
        static::deleted($flush);
    }
}
