<?php

namespace App\Actions\Shop;

use App\Models\Shop;
use App\Models\User;
use App\Support\Setting;
use Illuminate\Support\Facades\DB;

class PublishShop
{
    public function handle(Shop $shop): bool
    {
        return DB::transaction(function () use ($shop) {
            $owner = User::lockForUpdate()->findOrFail($shop->user_id);
            $shop->refresh();

            if ($shop->status === 'suspended') {
                return false;
            }

            if (! $shop->subscription?->isActive()) {
                if ($shop->subscription || $owner->trial_used_at) {
                    return false;
                }

                $shop->subscription()->create([
                    'plan_id' => Setting::get('trial_plan_id'),
                    'trial_ends_at' => now()->addDays((int) Setting::get('trial_days', 14)),
                ]);
                $owner->forceFill(['trial_used_at' => now()])->save();
            }

            return $shop->update(['status' => 'active']);
        });
    }
}
