<?php

namespace App\Models;

use App\Enums\Feature;
use App\Support\ShopCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Shop extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        $flush = fn (self $shop) => ShopCache::invalidateShop($shop->id, true);

        static::saved($flush);
        static::deleted($flush);
        static::restored($flush);
    }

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

    public function customers(): HasMany
    {
        return $this->hasMany(ShopCustomer::class);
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

    public function subscription(): HasOne
    {
        return $this->hasOne(Subscription::class);
    }

    public function canPublish(): bool
    {
        if ($this->status === 'suspended') {
            return false;
        }

        if ($this->subscription?->isActive()) {
            return true;
        }

        if ($this->subscription) {
            return false;
        }

        $trialUsed = DB::table('users')->where('id', $this->user_id)->value('trial_used_at');

        return $trialUsed === null;
    }

    public function hasFeature(Feature $feature): bool
    {
        $subscription = $this->subscription;
        if (! $subscription?->isActive()) {
            return false;
        }

        $plan = $subscription->plan;
        if (! $plan && $trialPlanId = DB::table('system_settings')->where('key', 'trial_plan_id')->value('value')) {
            $plan = Plan::find($trialPlanId);
        }

        return in_array($feature->value, $plan?->features ?? [], true);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
