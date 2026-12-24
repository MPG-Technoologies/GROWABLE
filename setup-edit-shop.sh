#!/usr/bin/env bash
# Run from the GROWABLE project folder:  bash setup-edit-shop.sh
set -euo pipefail
[ -f artisan ] || { echo "Run this inside the project folder."; exit 1; }

mkdir -p app/Actions/Shop resources/views/shops

cat > app/Actions/Shop/ResolveShopLocation.php << 'EOF'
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
EOF

cat > app/Http/Controllers/ShopEditController.php << 'EOF'
<?php

namespace App\Http\Controllers;

use App\Actions\Shop\ResolveShopLocation;
use App\Models\Shop;
use App\Models\ShopCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ShopEditController extends Controller
{
    public function edit(Request $request, Shop $shop): View
    {
        abort_unless($shop->user_id === $request->user()->id, 403);

        $categories = ShopCategory::orderBy('name')->get();

        return view('shops.edit', compact('shop', 'categories'));
    }

    public function update(Request $request, Shop $shop, ResolveShopLocation $resolve): RedirectResponse
    {
        abort_unless($shop->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:shop_categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'google_review_url' => ['nullable', 'url', 'max:500'],
            'status' => ['nullable', 'in:draft,active'],
            'formatted_address' => ['nullable', 'string', 'max:500'],
            'country_code' => ['nullable', 'required_with:formatted_address', 'alpha', 'size:2'],
            'country_name' => ['nullable', 'required_with:formatted_address', 'string', 'max:100'],
            'city_name' => ['nullable', 'string', 'max:100'],
            'latitude' => ['nullable', 'required_with:formatted_address', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:formatted_address', 'numeric', 'between:-180,180'],
            'google_place_id' => ['nullable', 'string', 'max:255', Rule::unique('shops')->ignore($shop->id)],
            'google_maps_url' => ['nullable', 'url', 'max:500'],
        ]);

        $changes = [
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'description' => $data['description'] ?? null,
            'google_review_url' => $data['google_review_url'] ?? null,
        ];

        // Owners can only switch between draft and active.
        if (! empty($data['status']) && in_array($shop->status, ['draft', 'active'], true)) {
            $changes['status'] = $data['status'];
        }

        if (! empty($data['formatted_address'])) {
            $changes += $resolve->handle($data);

            foreach (['google_place_id', 'google_maps_url'] as $field) {
                if (! empty($data[$field])) {
                    $changes[$field] = $data[$field];
                }
            }
        }

        $shop->update($changes);

        return redirect()->route('dashboard')->with('status', 'Shop updated.');
    }
}
EOF

cat > resources/views/shops/edit.blade.php << 'EOF'
<x-layouts::app :title="__('Edit shop')">
    @php($input = 'w-full rounded-lg border border-zinc-300 px-3 py-2.5 dark:border-white/15 dark:bg-[#0A120E]')

    <form method="POST" action="{{ route('dashboard.shops.update', $shop) }}" class="w-full max-w-xl space-y-4">
        @csrf
        @method('PUT')
        <h1 class="text-2xl font-bold">Edit {{ $shop->name }}</h1>

        @if($errors->any())
            <p class="text-sm text-red-600">{{ $errors->first() }}</p>
        @endif

        <label class="block text-sm font-medium">Shop name
            <input name="name" required value="{{ old('name', $shop->name) }}" class="{{ $input }}">
        </label>

        <label class="block text-sm font-medium">Category
            <select name="category_id" required class="{{ $input }}">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $shop->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>

        <label class="block text-sm font-medium">Description
            <textarea name="description" rows="3" class="{{ $input }}">{{ old('description', $shop->description) }}</textarea>
        </label>

        <label class="block text-sm font-medium">Google review link
            <input name="google_review_url" value="{{ old('google_review_url', $shop->google_review_url) }}" class="{{ $input }}">
        </label>

        <div>
            <p class="text-sm font-medium">Location</p>
            <p id="current-address" class="text-sm text-zinc-500">{{ old('formatted_address', $shop->formatted_address ?? $shop->address) ?: 'No location yet' }}</p>
            <div id="place-picker" class="mt-2"></div>
            @unless(config('services.google.maps_key'))
                <p class="text-sm text-amber-600">Add GOOGLE_MAPS_API_KEY to .env to search locations.</p>
            @endunless
        </div>

        @foreach(['formatted_address', 'country_code', 'country_name', 'city_name', 'latitude', 'longitude', 'google_place_id', 'google_maps_url'] as $field)
            <input type="hidden" name="{{ $field }}" id="{{ $field }}" value="{{ old($field) }}">
        @endforeach

        @if(in_array($shop->status, ['draft', 'active']))
            <label class="block text-sm font-medium">Status
                <select name="status" class="{{ $input }}">
                    <option value="draft" @selected(old('status', $shop->status) === 'draft')>Draft (hidden)</option>
                    <option value="active" @selected(old('status', $shop->status) === 'active')>Published</option>
                </select>
            </label>
        @endif

        <button class="rounded-lg bg-[#19312a] px-4 py-3 font-bold text-white">Save</button>
    </form>

    @if(config('services.google.maps_key'))
        <script>
            async function initPlacePicker() {
                const { PlaceAutocompleteElement } = await google.maps.importLibrary('places');
                const picker = new PlaceAutocompleteElement();
                document.getElementById('place-picker').append(picker);

                picker.addEventListener('gmp-select', async ({ placePrediction }) => {
                    const place = placePrediction.toPlace();
                    await place.fetchFields({
                        fields: ['addressComponents', 'formattedAddress', 'location', 'id', 'types', 'googleMapsURI'],
                    });

                    const find = (type) => (place.addressComponents || []).find((c) => c.types.includes(type));
                    const set = (id, value) => (document.getElementById(id).value = value ?? '');
                    const country = find('country');
                    const city = find('locality') || find('postal_town')
                        || find('sublocality_level_1') || find('administrative_area_level_2');
                    const isBusiness = (place.types || []).includes('establishment');

                    set('formatted_address', place.formattedAddress);
                    set('country_code', country?.shortText);
                    set('country_name', country?.longText);
                    set('city_name', city?.longText);
                    set('latitude', place.location?.lat().toFixed(7));
                    set('longitude', place.location?.lng().toFixed(7));
                    set('google_place_id', isBusiness ? place.id : '');
                    set('google_maps_url', place.googleMapsURI);
                    document.getElementById('current-address').textContent = place.formattedAddress;
                });
            }
        </script>
        <script async src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_key') }}&loading=async&callback=initPlacePicker"></script>
    @endif
</x-layouts::app>
EOF

python3 << 'EOF'
def edit(path, old, new, done):
    text = open(path).read()
    if done in text:
        return print("Already set:", path)
    if old not in text:
        raise SystemExit("Could not update " + path + ", send me this file.")
    open(path, "w").write(text.replace(old, new, 1))
    print("Updated:", path)

store = "    Route::post('dashboard/shops', [ShopController::class, 'store'])->name('dashboard.shops.store');\n"
edit("routes/web.php", store, store
     + "    Route::get('dashboard/shops/{shop}/edit', [\\App\\Http\\Controllers\\ShopEditController::class, 'edit'])->name('dashboard.shops.edit');\n"
     + "    Route::put('dashboard/shops/{shop}', [\\App\\Http\\Controllers\\ShopEditController::class, 'update'])->name('dashboard.shops.update');\n",
     "dashboard.shops.edit")

edit("config/services.php", "return [\n",
     "return [\n\n    'google' => [\n        'maps_key' => env('GOOGLE_MAPS_API_KEY'),\n    ],\n",
     "GOOGLE_MAPS_API_KEY")

edit("resources/views/dashboard.blade.php",
     "href=\"{{ route('shops.show', $shop) }}\"",
     "href=\"{{ route('dashboard.shops.edit', $shop) }}\"",
     "dashboard.shops.edit")
EOF

grep -q '^GOOGLE_MAPS_API_KEY=' .env || printf '\nGOOGLE_MAPS_API_KEY=\n' >> .env
php artisan optimize:clear
echo "Done."
