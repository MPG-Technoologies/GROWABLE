<?php

namespace App\Models;

use App\Models\Concerns\InvalidatesShopCache;
use Illuminate\Database\Eloquent\Model;

class ShopPhoto extends Model
{
    use InvalidatesShopCache;

    protected $fillable = ['shop_id', 'url', 'order'];
}
