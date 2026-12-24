<x-layouts::app :title="__('Edit shop')">
    @php($input = 'w-full rounded-lg border border-zinc-300 px-3 py-2.5 dark:border-white/15 dark:bg-[#0A120E]')

    <div class="w-full max-w-3xl">
        <h1 class="text-2xl font-bold">Edit {{ $shop->name }}</h1>

        <div class="mt-5 flex gap-2 overflow-x-auto border-b border-zinc-200 dark:border-white/10" role="tablist">
            @foreach(['Details', 'Location', 'QR Code', 'Photos', 'Items', 'Offers', 'Hours'] as $tab)
                <button type="button" data-tab="{{ Str::slug($tab) }}" class="shop-tab whitespace-nowrap border-b-2 border-transparent px-3 py-3 text-sm font-medium text-zinc-500">{{ $tab }}</button>
            @endforeach
        </div>

        @if($errors->any())
            <p class="mt-4 text-sm text-red-600">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('dashboard.shops.update', $shop) }}" class="mt-5">
            @csrf
            @method('PUT')

            <section data-panel="details" class="shop-panel space-y-4">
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
                @if(in_array($shop->status, ['draft', 'active']))
                    <label class="block text-sm font-medium">Status
                        <select name="status" class="{{ $input }}">
                            <option value="draft" @selected(old('status', $shop->status) === 'draft')>Draft (hidden)</option>
                            <option value="active" @selected(old('status', $shop->status) === 'active')>Published</option>
                        </select>
                    </label>
                @endif
            </section>

            <section data-panel="location" class="shop-panel hidden space-y-4">
                <p id="current-address" class="text-sm text-zinc-500">{{ old('formatted_address', $shop->formatted_address ?? $shop->address) ?: 'No location yet' }}</p>
                <div id="place-picker"></div>
                @unless(config('services.google.maps_key'))
                    <p class="text-sm text-amber-600">Add GOOGLE_MAPS_API_KEY to .env to search locations.</p>
                @endunless
                @foreach(['formatted_address', 'country_code', 'country_name', 'city_name', 'latitude', 'longitude', 'google_place_id', 'google_maps_url'] as $field)
                    <input type="hidden" name="{{ $field }}" id="{{ $field }}" value="{{ old($field) }}">
                @endforeach
            </section>

            <section data-panel="qr-code" class="shop-panel hidden">
                <div class="rounded-2xl border border-zinc-200 p-6 text-center dark:border-white/10">
                    <div class="mx-auto max-w-xs">{!! $qrSvg !!}</div>
                    <p class="mt-4 text-sm text-zinc-500">{{ $scanCount }} scans</p>
                    <a href="{{ route('dashboard.shops.qr.download', $shop) }}" class="mt-4 inline-block rounded-lg bg-[#19312a] px-4 py-3 font-bold text-white">Download PNG</a>
                </div>
            </section>

            @foreach(['photos', 'items', 'offers', 'hours'] as $placeholder)
                <section data-panel="{{ $placeholder }}" class="shop-panel hidden rounded-2xl border border-zinc-200 p-8 text-zinc-500 dark:border-white/10">Coming soon</section>
            @endforeach

            <div class="mt-6 shop-save">
                <button class="rounded-lg bg-[#19312a] px-4 py-3 font-bold text-white">Save</button>
            </div>
        </form>
    </div>

    <script>
        const tabs = document.querySelectorAll('.shop-tab');
        const panels = document.querySelectorAll('.shop-panel');
        const save = document.querySelector('.shop-save');
        function showTab(name) {
            tabs.forEach(tab => {
                const active = tab.dataset.tab === name;
                tab.classList.toggle('border-[#19312a]', active);
                tab.classList.toggle('text-zinc-900', active);
                tab.classList.toggle('dark:text-white', active);
            });
            panels.forEach(panel => panel.classList.toggle('hidden', panel.dataset.panel !== name));
            save.classList.toggle('hidden', ['qr-code', 'photos', 'items', 'offers', 'hours'].includes(name));
        }
        tabs.forEach(tab => tab.addEventListener('click', () => showTab(tab.dataset.tab)));
        showTab('details');
    </script>

    @if(config('services.google.maps_key'))
        <script>
            async function initPlacePicker() {
                const { PlaceAutocompleteElement } = await google.maps.importLibrary('places');
                const picker = new PlaceAutocompleteElement();
                document.getElementById('place-picker').append(picker);
                picker.addEventListener('gmp-select', async ({ placePrediction }) => {
                    const place = placePrediction.toPlace();
                    await place.fetchFields({ fields: ['addressComponents', 'formattedAddress', 'location', 'id', 'types', 'googleMapsURI'] });
                    const find = (type) => (place.addressComponents || []).find((c) => c.types.includes(type));
                    const set = (id, value) => (document.getElementById(id).value = value ?? '');
                    const country = find('country');
                    const city = find('locality') || find('postal_town') || find('sublocality_level_1') || find('administrative_area_level_2');
                    set('formatted_address', place.formattedAddress);
                    set('country_code', country?.shortText);
                    set('country_name', country?.longText);
                    set('city_name', city?.longText);
                    set('latitude', place.location?.lat().toFixed(7));
                    set('longitude', place.location?.lng().toFixed(7));
                    set('google_place_id', (place.types || []).includes('establishment') ? place.id : '');
                    set('google_maps_url', place.googleMapsURI);
                    document.getElementById('current-address').textContent = place.formattedAddress;
                });
            }
        </script>
        <script async src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_key') }}&loading=async&callback=initPlacePicker"></script>
    @endif
</x-layouts::app>
