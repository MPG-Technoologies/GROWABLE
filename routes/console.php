<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schedule;
use App\Models\Subscription;
use App\Models\Shop;
use App\Services\GooglePlacesService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    Subscription::with('shop.owner')->lazyById()->each(function (Subscription $subscription) {
        $end = $subscription->endsAt();
        $shop = $subscription->shop;
        if (! $end || ! $shop?->owner) {
            return;
        }

        $type = match (true) {
            $end->isFuture() && $end->lte(now()->addDays(7)) => 'upcoming',
            $end->isPast() && $end->gt(now()->subDays(7)) => 'expired',
            default => null,
        };

        if (! $type) {
            return;
        }

        $inserted = DB::table('shop_reminders')->insertOrIgnore([
            'shop_id' => $shop->id,
            'type' => $type,
            'period_ends_at' => $end,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($inserted) {
            $text = $type === 'upcoming'
                ? "{$shop->name} expires on {$end->toDayDateTimeString()} UTC. Extend to stay public."
                : "{$shop->name} has expired. Extend now: its QR code stops on {$end->copy()->addDays(7)->toDayDateTimeString()} UTC.";
            Mail::raw($text, fn ($message) => $message->to($shop->owner->email)->subject('Your shop subscription'));
        }
    });
})->hourly();

Schedule::call(function (GooglePlacesService $googlePlaces) {
    Shop::whereNotNull('google_place_id')->active()->lazyById()->each(
        fn (Shop $shop) => $googlePlaces->fetchReviews($shop),
    );
})->everySixHours();

Schedule::call(function (GooglePlacesService $googlePlaces) {
    Shop::whereNotNull('google_place_id')->active()->lazyById()->each(
        fn (Shop $shop) => $googlePlaces->fetchRating($shop),
    );
})->daily();
