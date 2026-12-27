<?php

namespace App\Services;

use App\Models\GoogleRatingSnapshot;
use App\Models\GoogleReview;
use App\Models\Shop;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Carbon;

class GooglePlacesService
{
    public function fetchReviews(Shop $shop): void
    {
        $this->fetch($shop, 'reviews');
    }

    public function fetchRating(Shop $shop): void
    {
        $this->fetch($shop, 'rating');
    }

    private function fetch(Shop $shop, string $type): void
    {
        if (! $shop->google_place_id || ! config('services.google.maps_key')) {
            $this->log($shop, $type, 'failed', 'Google Place ID or API key missing.');
            return;
        }

        $response = Http::get('https://maps.googleapis.com/maps/api/place/details/json', [
            'place_id' => $shop->google_place_id,
            'fields' => 'rating,user_ratings_total,reviews',
            'key' => config('services.google.maps_key'),
        ]);

        if (! $response->successful() || ($response->json('status') !== 'OK')) {
            $this->log($shop, $type, 'failed', $response->json('error_message') ?? $response->json('status') ?? 'Request failed.');
            return;
        }

        $result = $response->json('result', []);

        if ($type === 'rating') {
            GoogleRatingSnapshot::create([
                'shop_id' => $shop->id,
                'rating' => $result['rating'] ?? 0,
                'review_count' => $result['user_ratings_total'] ?? 0,
                'fetched_at' => now(),
            ]);
        } else {
            foreach ($result['reviews'] ?? [] as $review) {
                GoogleReview::updateOrCreate(
                    ['google_review_id' => $review['time'].':'.$shop->id.':'.$review['author_name']],
                    [
                        'shop_id' => $shop->id,
                        'author_name' => $review['author_name'] ?? 'Anonymous',
                        'rating' => $review['rating'] ?? 0,
                        'body' => $review['text'] ?? null,
                        'reviewed_at' => Carbon::createFromTimestamp($review['time'] ?? now()->timestamp),
                        'fetched_at' => now(),
                    ],
                );
            }
        }

        $this->log($shop, $type, 'success', null);
    }

    private function log(Shop $shop, string $type, string $status, ?string $message): void
    {
        DB::table('google_fetch_logs')->insert([
            'shop_id' => $shop->id,
            'type' => $type,
            'status' => $status,
            'message' => $message,
            'attempted_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
