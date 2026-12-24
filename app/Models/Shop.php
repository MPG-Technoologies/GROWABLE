<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shop extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'category_id', 'name', 'slug', 'description', 'overview', 'about',
        'address', 'country_id', 'city_id', 'formatted_address', 'latitude', 'longitude',
        'google_maps_url', 'website_url', 'cover_photo', 'qr_token',
        'google_review_url', 'google_place_id', 'status',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ShopCategory::class, 'category_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ShopPhoto::class)->orderBy('order');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShopItem::class)->orderBy('order');
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(ShopEvent::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(GoogleReview::class);
    }

    public function ratingSnapshots(): HasMany
    {
        return $this->hasMany(GoogleRatingSnapshot::class);
    }

    public function latestRating(): HasOne
    {
        return $this->hasOne(GoogleRatingSnapshot::class)->latestOfMany('fetched_at');
    }

    public function latestReview(): HasOne
    {
        return $this->hasOne(GoogleReview::class)->latestOfMany('reviewed_at');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
