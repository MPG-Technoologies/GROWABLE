<?php

namespace App\Models;

use App\Models\Concerns\InvalidatesShopCache;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use InvalidatesShopCache;

    protected $table = 'offers';

    protected $fillable = ['shop_id', 'title', 'description', 'valid_from', 'valid_until', 'status'];
}
