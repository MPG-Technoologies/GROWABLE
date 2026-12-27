<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! \App\Models\Plan::where('is_active', true)->exists()) {
            \App\Models\Plan::create([
                'name' => 'Standard',
                'monthly_price_centavos' => 99900,
                'yearly_discount_percent' => 10,
                'features' => ['analytics', 'reviews', 'customers', 'offers', 'locations'],
                'is_active' => true,
            ]);
        }
        $this->call(ShopSeeder::class);
    }
}
