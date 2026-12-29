<?php

namespace App\Models;

use App\Support\ShopCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShopCategory extends Model
{
    protected $fillable = ['name', 'slug'];

    protected static function booted(): void
    {
        static::saved(fn () => ShopCache::invalidatePublicCatalog());
        static::deleted(fn () => ShopCache::invalidatePublicCatalog());
    }

    public function shops(): HasMany
    {
        return $this->hasMany(Shop::class, 'category_id');
    }
}
