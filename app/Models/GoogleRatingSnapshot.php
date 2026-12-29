<?php

namespace App\Models;

use App\Models\Concerns\InvalidatesShopCache;
use Illuminate\Database\Eloquent\Model;

class GoogleRatingSnapshot extends Model
{
    use InvalidatesShopCache;

    public $timestamps = false;

    protected $fillable = ['shop_id', 'rating', 'review_count', 'fetched_at'];
}
