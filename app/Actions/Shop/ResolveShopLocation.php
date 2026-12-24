<?php

namespace App\Actions\Shop;

use App\Models\City;
use App\Models\Country;

class ResolveShopLocation
{
    /**
     * Find or create the country and city, and return the shop columns.
     */
    public function handle(array $data): array
    {
        $country = Country::firstOrCreate(
            ['iso_code' => strtoupper($data['country_code'])],
            ['name' => $data['country_name']],
        );

        $city = empty($data['city_name']) ? null : City::firstOrCreate([
            'country_id' => $country->id,
            'name' => $data['city_name'],
        ]);

        return [
            'country_id' => $country->id,
            'city_id' => $city?->id,
            'formatted_address' => $data['formatted_address'],
            'address' => mb_substr($data['formatted_address'], 0, 255),
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
        ];
    }
}
