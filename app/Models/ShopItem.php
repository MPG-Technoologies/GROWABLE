<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopItem extends Model
{
    protected $fillable = [
        'shop_id', 'type', 'name', 'description', 'price', 'price_label', 'photo_url', 'order', 'status',
    ];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }
}
