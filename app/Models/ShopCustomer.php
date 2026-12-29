<?php

namespace App\Models;

use App\Models\Concerns\InvalidatesShopCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShopCustomer extends Model
{
    use InvalidatesShopCache;

    protected bool $affectsPublicCatalogCache = false;

    protected $fillable = ['shop_id', 'name', 'phone', 'email', 'link_token', 'sent_at', 'redirected_at'];

    protected function casts(): array
    {
        return ['sent_at' => 'datetime', 'redirected_at' => 'datetime'];
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function markReached(): void
    {
        $this->update(['redirected_at' => now()]);
    }
}
