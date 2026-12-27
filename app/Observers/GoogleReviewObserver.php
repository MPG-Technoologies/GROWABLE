<?php

namespace App\Observers;

use App\Models\AppNotification;
use App\Models\GoogleReview;
use Illuminate\Support\Facades\Http;

class GoogleReviewObserver
{
    public function created(GoogleReview $review): void
    {
        AppNotification::create([
            'user_id' => $review->shop->owner->id,
            'shop_id' => $review->shop_id,
            'type' => 'new_review',
            'title' => 'New Google review',
            'message' => "{$review->author_name} left a {$review->rating}-star review.",
            'tab' => 'reviews',
            'is_read' => false,
        ]);

        if (config('services.resend.key') && $review->shop->owner->email) {
            Http::withToken(config('services.resend.key'))->post('https://api.resend.com/emails', [
                'from' => 'ReviewBoost <onboarding@resend.dev>',
                'to' => [$review->shop->owner->email],
                'subject' => "New review for {$review->shop->name}",
                'html' => "{$review->author_name} left a {$review->rating}-star review.",
            ]);
        }
    }
}
