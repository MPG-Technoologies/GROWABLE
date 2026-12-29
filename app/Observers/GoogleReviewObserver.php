<?php

namespace App\Observers;

use App\Jobs\SendResendEmailJob;
use App\Models\AppNotification;
use App\Models\GoogleReview;

class GoogleReviewObserver
{
    public function created(GoogleReview $review): void
    {
        $review->loadMissing('shop.owner');
        $shop = $review->shop;
        $owner = $shop?->owner;

        if (! $shop || ! $owner) {
            return;
        }

        AppNotification::create([
            'user_id' => $owner->id,
            'shop_id' => $review->shop_id,
            'type' => 'new_review',
            'title' => 'New Google review',
            'message' => "{$review->author_name} left a {$review->rating}-star review.",
            'tab' => 'reviews',
            'is_read' => false,
        ]);

        if (config('services.resend.key') && $owner->email) {
            $body = "{$review->author_name} left a {$review->rating}-star review.";

            SendResendEmailJob::dispatch(
                to: $owner->email,
                subject: "New review for {$shop->name}",
                html: $body,
                text: $body,
                metadata: [
                    'context' => 'new_google_review',
                    'shop_id' => $review->shop_id,
                    'review_id' => $review->id,
                ],
            );
        }
    }
}
