<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopPhoto extends Model
{
    protected $fillable = ['shop_id', 'url', 'order'];
}
