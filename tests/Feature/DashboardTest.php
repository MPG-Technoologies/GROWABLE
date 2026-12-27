<?php

use App\Models\User;
use App\Models\Shop;
use App\Models\ShopCategory;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('my shops lists only the logged in users shops', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $category = ShopCategory::create(['name' => 'Restaurant', 'slug' => 'restaurant']);
    Shop::create(['user_id' => $user->id, 'category_id' => $category->id, 'name' => 'My Shop', 'slug' => 'my-shop', 'qr_token' => 'my-token', 'status' => 'draft']);
    Shop::create(['user_id' => $other->id, 'category_id' => $category->id, 'name' => 'Other Shop', 'slug' => 'other-shop', 'qr_token' => 'other-token', 'status' => 'draft']);

    $this->actingAs($user)
        ->get(route('dashboard.shops'))
        ->assertOk()
        ->assertSee('My Shop')
        ->assertDontSee('Other Shop');
});

test('only a shop owner can edit a shop', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $category = ShopCategory::create(['name' => 'Cafe', 'slug' => 'cafe']);
    $shop = Shop::create(['user_id' => $owner->id, 'category_id' => $category->id, 'name' => 'Owner Shop', 'slug' => 'owner-shop', 'qr_token' => 'owner-token', 'status' => 'draft']);

    $this->actingAs($owner)
        ->get(route('dashboard.shops.edit', $shop))
        ->assertOk();
    $this->actingAs($owner)
        ->get(route('dashboard.shops.qr.download', $shop))
        ->assertOk();

    $this->actingAs($other)
        ->get(route('dashboard.shops.edit', $shop))
        ->assertForbidden()
        ->assertViewIs('errors.403');
});

test('only a shop owner can open the shop client page', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $category = ShopCategory::create(['name' => 'Bar', 'slug' => 'bar']);
    $shop = Shop::create(['user_id' => $owner->id, 'category_id' => $category->id, 'name' => 'Client Shop', 'slug' => 'client-shop', 'qr_token' => 'client-token', 'status' => 'draft']);

    $this->actingAs($owner)
        ->get(route('dashboard.shops.client', $shop))
        ->assertOk();

    $this->actingAs($other)
        ->get(route('dashboard.shops.client', $shop))
        ->assertForbidden()
        ->assertViewIs('errors.403');
});

test('authenticated users can visit inbox billing and help pages', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('dashboard.inbox'))->assertOk();
    $this->actingAs($user)->get(route('dashboard.billing'))->assertOk();
    $this->actingAs($user)->get(route('dashboard.help'))->assertOk();
});

test('payment webhook rejects unsigned requests', function () {
    $this->post(route('billing.webhook'), [])
        ->assertUnauthorized();
});
