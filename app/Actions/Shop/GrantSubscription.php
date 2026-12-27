<?php

namespace App\Actions\Shop;

use App\Models\Plan;
use App\Models\Shop;
use App\Models\SubscriptionPayment;
use Illuminate\Support\Str;

class GrantSubscription
{
    public function handle(Shop $shop, ?Plan $plan, int $days, ?string $comment = null)
    {
        $subscription = $shop->subscription()->firstOrCreate([]);
        $from = collect([now(), $subscription->trial_ends_at, $subscription->paid_until])->filter()->max();

        $subscription->update([
            'plan_id' => $plan?->id ?? $subscription->plan_id,
            'paid_until' => $from->copy()->addDays($days),
        ]);

        SubscriptionPayment::create([
            'shop_id' => $shop->id,
            'plan_id' => $plan?->id,
            'amount_centavos' => 0,
            'months' => null,
            'gateway_ref' => 'admin:'.Str::uuid(),
            'status' => 'paid',
            'paid_at' => now(),
            'notes' => $comment,
        ]);

        return $subscription;
    }
}
