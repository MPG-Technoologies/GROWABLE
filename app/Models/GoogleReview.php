<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoogleReview extends Model
{
    protected $fillable = [
        'shop_id', 'google_review_id', 'author_name', 'rating', 'body', 'reviewed_at', 'fetched_at',
    ];
}
