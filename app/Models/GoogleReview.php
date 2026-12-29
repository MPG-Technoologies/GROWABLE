<?php

namespace App\Models;

use App\Models\Concerns\InvalidatesShopCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GoogleReview extends Model
{
    use InvalidatesShopCache;

    protected $fillable = [
        'shop_id', 'google_review_id', 'author_name', 'rating', 'body', 'reviewed_at', 'fetched_at',
    ];

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }
}
