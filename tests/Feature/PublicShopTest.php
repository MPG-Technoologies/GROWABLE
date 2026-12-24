<?php

use App\Models\GoogleRatingSnapshot;
use App\Models\Shop;
use Database\Seeders\ShopSeeder;

test('shop directory uses real ratings and filters shops by rating and category search', function () {
    $this->seed(ShopSeeder::class);

    $this->get(route('shops.show', 'the-garden-table'))
        ->assertOk()
        ->assertSee('No rating yet')
        ->assertSee('About us')
        ->assertSee('Open Google Maps')
        ->assertSee('Visit official website');

    $gardenTable = Shop::where('slug', 'the-garden-table')->firstOrFail();
    $copperFork = Shop::where('slug', 'copper-fork')->firstOrFail();

    GoogleRatingSnapshot::create([
        'shop_id' => $gardenTable->id,
        'rating' => 4.7,
        'review_count' => 18,
        'fetched_at' => now(),
    ]);

    GoogleRatingSnapshot::create([
        'shop_id' => $copperFork->id,
        'rating' => 4.2,
        'review_count' => 9,
        'fetched_at' => now(),
    ]);

    $this->get(route('shops.index'))
        ->assertOk()
        ->assertSee('search and discover')
        ->assertSee('All categories')
        ->assertSee('Discover')
        ->assertSee('Services')
        ->assertSee('data-theme-toggle')
        ->assertDontSee('Sign in')
        ->assertDontSee('Join Growable')
        ->assertDontSee('4.8 <span class="text-brand-gold">');

    $this->get(route('shops.index', ['rating' => '4.5']))
        ->assertOk()
        ->assertSee('The Garden Table')
        ->assertDontSee('Copper Fork');

    $this->get(route('shops.index', ['search' => 'Wellness']))
        ->assertOk()
        ->assertSee('Luma Skin Studio')
        ->assertDontSee('The Garden Table');
});
