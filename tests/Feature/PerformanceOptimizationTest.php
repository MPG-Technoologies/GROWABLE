<?php

use App\Jobs\SendResendEmailJob;
use App\Models\GoogleRatingSnapshot;
use App\Models\GoogleReview;
use App\Models\Plan;
use App\Models\Shop;
use App\Models\ShopCategory;
use App\Models\ShopCustomer;
use App\Models\ShopEvent;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

test('shop edit customer email and google review notifications dispatch SendResendEmailJob', function () {
    Queue::fake();
    config(['services.resend.key' => 're_test_key']);

    $owner = User::factory()->create(['email' => 'owner@example.com']);
    $category = ShopCategory::create(['name' => 'Food', 'slug' => 'food']);
    $shop = Shop::create([
        'user_id' => $owner->id,
        'category_id' => $category->id,
        'name' => 'Test Bistro',
        'slug' => 'test-bistro',
        'qr_token' => 'test-bistro-token',
        'status' => 'active',
    ]);
    $plan = Plan::create([
        'name' => 'Standard',
        'monthly_price_centavos' => 99900,
        'yearly_discount_percent' => 10,
        'features' => ['customers', 'reviews', 'analytics'],
        'is_active' => true,
    ]);
    Subscription::create([
        'shop_id' => $shop->id,
        'plan_id' => $plan->id,
        'paid_until' => now()->addMonth(),
    ]);
    $customer = ShopCustomer::create([
        'shop_id' => $shop->id,
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'link_token' => 'cust-token-123',
    ]);

    $this->actingAs($owner)
        ->post(route('dashboard.shops.customers.send', [$shop, $customer]))
        ->assertRedirect();

    Queue::assertPushed(SendResendEmailJob::class, function (SendResendEmailJob $job) {
        return $job->to === 'jane@example.com'
            && str_contains($job->subject, 'Test Bistro')
            && ($job->metadata['context'] ?? null) === 'customer_review_invite';
    });

    GoogleReview::create([
        'shop_id' => $shop->id,
        'google_review_id' => 'rev-1',
        'author_name' => 'Alice',
        'rating' => 5,
        'body' => 'Great!',
        'reviewed_at' => now(),
        'fetched_at' => now(),
    ]);

    Queue::assertPushed(SendResendEmailJob::class, function (SendResendEmailJob $job) {
        return $job->to === 'owner@example.com'
            && str_contains($job->subject, 'Test Bistro')
            && ($job->metadata['context'] ?? null) === 'new_google_review';
    });
});

test('SendResendEmailJob posts payload to Resend API when key is configured', function () {
    Http::fake([
        'https://api.resend.com/emails' => Http::response(['id' => 'email_123'], 200),
    ]);

    config(['services.resend.key' => 're_test_key', 'mail.from.address' => 'noreply@growable.test', 'mail.from.name' => 'Growable']);

    $job = new SendResendEmailJob(
        to: 'user@example.com',
        subject: 'Hello',
        html: '<p>Hi</p>',
        text: 'Hi',
        metadata: ['context' => 'test'],
    );
    $job->handle();

    Http::assertSent(function ($request) {
        return $request->url() === 'https://api.resend.com/emails'
            && $request['to'] === ['user@example.com']
            && $request['subject'] === 'Hello';
    });
});

test('public shop show returns ETag and 304 Not Modified and invalidates on update', function () {
    config(['cache.default' => 'database']);
    Cache::flush();
    $owner = User::factory()->create();
    $category = ShopCategory::create(['name' => 'Retail', 'slug' => 'retail']);
    $shop = Shop::create([
        'user_id' => $owner->id,
        'category_id' => $category->id,
        'name' => 'Oak Goods',
        'slug' => 'oak-goods',
        'qr_token' => 'oak-goods-token',
        'status' => 'active',
    ]);

    $this->get(route('home'))->assertOk();
    $this->get(route('home'))->assertOk();

    $indexFirst = $this->get(route('shops.index'))->assertOk();
    $this->get(route('shops.index'))->assertOk();
    $this->withHeaders(['If-None-Match' => $indexFirst->headers->get('ETag')])
        ->get(route('shops.index'))
        ->assertStatus(304);

    $first = $this->get(route('shops.show', $shop))->assertOk();
    $etag = $first->headers->get('ETag');
    expect($etag)->not->toBeNull();

    $this->get(route('shops.show', $shop))->assertOk();

    $this->withHeaders(['If-None-Match' => $etag])
        ->get(route('shops.show', $shop))
        ->assertStatus(304);

    GoogleRatingSnapshot::create([
        'shop_id' => $shop->id,
        'rating' => 4.9,
        'review_count' => 12,
        'fetched_at' => now(),
    ]);

    $second = $this->withHeaders(['If-None-Match' => $etag])
        ->get(route('shops.show', $shop))
        ->assertOk()
        ->assertSee('4.9');

    expect($second->headers->get('ETag'))->not->toBe($etag);
});

test('dashboard aggregates shop events efficiently and admin pages cache cleanly', function () {
    Cache::flush();
    $admin = User::factory()->create(['role' => 'admin']);
    $category = ShopCategory::create(['name' => 'Spa', 'slug' => 'spa']);
    $shop = Shop::create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'name' => 'Calm Spa',
        'slug' => 'calm-spa',
        'qr_token' => 'calm-spa-token',
        'status' => 'active',
    ]);

    ShopEvent::create([
        'shop_id' => $shop->id,
        'event_type' => 'profile_view',
        'source' => 'direct',
        'session_id' => 'sess-1',
        'ip_address' => '127.0.0.1',
        'created_at' => now(),
    ]);
    ShopEvent::create([
        'shop_id' => $shop->id,
        'event_type' => 'google_redirect',
        'source' => 'qr',
        'session_id' => 'sess-1',
        'ip_address' => '127.0.0.1',
        'created_at' => now(),
    ]);

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Your overview');

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('admin.analytics'))
        ->assertOk();
});
