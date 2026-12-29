<?php

namespace App\Models;

use App\Support\Setting;
use App\Support\ShopCache;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Subscription extends Model
{
    protected $fillable = ['shop_id', 'plan_id', 'trial_ends_at', 'paid_until'];

    protected static function booted(): void
    {
        $flush = fn (self $sub) => ShopCache::invalidateShop($sub->shop_id, false);

        static::saved($flush);
        static::deleted($flush);
    }

    protected function trialEndsAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value, 'UTC') : null,
            set: fn ($value) => $value ? Carbon::parse($value)->utc()->format('Y-m-d H:i:s') : null,
        );
    }

    protected function paidUntil(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value, 'UTC') : null,
            set: fn ($value) => $value ? Carbon::parse($value)->utc()->format('Y-m-d H:i:s') : null,
        );
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function isActive(): bool
    {
        return ($this->trial_ends_at?->isFuture() ?? false) || ($this->paid_until?->isFuture() ?? false);
    }

    public function endsAt(): ?Carbon
    {
        $end = collect([$this->trial_ends_at, $this->paid_until])
            ->filter()
            ->max();

        return $end ? Carbon::instance($end->toMutable()) : null;
    }

    public function qrWorks(): bool
    {
        $graceDays = (int) Setting::get('qr_grace_days', 7);

        return (bool) $this->endsAt()?->copy()->addDays($graceDays)->isFuture();
    }

    public function extend(Plan $plan, int $months): void
    {
        $from = collect([now(), $this->trial_ends_at, $this->paid_until])->filter()->max();
        $this->update([
            'plan_id' => $plan->id,
            'paid_until' => $from->copy()->addMonthsNoOverflow($months),
        ]);
    }
}
