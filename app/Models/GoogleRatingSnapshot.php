<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoogleRatingSnapshot extends Model
{
    public $timestamps = false;

    protected $fillable = ['shop_id', 'rating', 'review_count', 'fetched_at'];
}
