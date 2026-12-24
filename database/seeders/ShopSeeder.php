<?php

namespace Database\Seeders;

use App\Models\Shop;
use App\Models\ShopCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::firstOrCreate(
            ['email' => 'owner@growable.test'],
            [
                'name' => 'Growable Demo Owner',
                'password' => Hash::make('password'),
                'role' => 'client',
                'status' => 'active',
                'email_verified_at' => now(),
            ],
        );

        $categories = [
            'Restaurants' => ['The Garden Table', 'Copper Fork'],
            'Beauty & Wellness' => ['Luma Skin Studio', 'Serenity Spa'],
            'Retail' => ['Good Goods Market', 'North & Pine'],
        ];

        foreach ($categories as $categoryName => $names) {
            $category = ShopCategory::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName],
            );

            foreach ($names as $name) {
                Shop::firstOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'user_id' => $owner->id,
                        'category_id' => $category->id,
                        'name' => $name,
                        'description' => 'A local favorite known for thoughtful service and a welcoming experience.',
                        'overview' => "Discover {$name} in our local community.",
                        'about' => 'Built around quality, care, and genuine customer relationships.',
                        'address' => '123 Main Street, Manila',
                        'google_maps_url' => 'https://maps.google.com',
                        'website_url' => 'https://example.com',
                        'google_review_url' => 'https://search.google.com/local/writereview',
                        'qr_token' => Str::random(32),
                        'status' => 'active',
                    ],
                );
            }
        }
    }
}
