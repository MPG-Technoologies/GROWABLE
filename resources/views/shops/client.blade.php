<x-layouts::app :title="$shop->name">
    @php
        $cover = $shop->photos->first()?->url;
        $rating = $shop->latestRating?->rating;
    @endphp

    <div class="flex w-full flex-col gap-5">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <div class="mt-2 flex items-center gap-3">
                    <h1 class="text-3xl font-bold">{{ $shop->name }}</h1>
                    <span class="rounded-full bg-emerald-500/15 px-2.5 py-1 text-xs font-semibold text-emerald-500">{{ ucfirst($shop->status) }}</span>
                </div>
                <p class="mt-1 text-sm text-zinc-500">{{ $shop->category?->name }} · {{ $shop->city?->name ?: 'Location not set' }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('dashboard.shops.edit', $shop) }}" class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-semibold dark:border-white/15">Edit Shop</a>
                @if($shop->status === 'active')
                    <a href="{{ route('shops.show', $shop) }}" target="_blank" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white">View Public Page</a>
                @endif
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-white/10 dark:bg-[#0E241B]">
                <p class="text-sm text-zinc-500">Profile views</p>
                <p class="mt-2 text-3xl font-bold">{{ $stats['views'] }}</p>
            </div>
            <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-white/10 dark:bg-[#0E241B]">
                <p class="text-sm text-zinc-500">QR scans</p>
                <p class="mt-2 text-3xl font-bold">{{ $stats['scans'] }}</p>
            </div>
            <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-white/10 dark:bg-[#0E241B]">
                <p class="text-sm text-zinc-500">Review redirects</p>
                <p class="mt-2 text-3xl font-bold">{{ $stats['redirects'] }}</p>
            </div>
            <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-white/10 dark:bg-[#0E241B]">
                <p class="text-sm text-zinc-500">Reviews</p>
                <p class="mt-2 text-3xl font-bold">{{ $stats['reviews'] }}</p>
            </div>
        </div>

        <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="space-y-5">
                <section class="overflow-hidden rounded-2xl border border-zinc-200 bg-white dark:border-white/10 dark:bg-[#0E241B]">
                    @if($cover)
                        <img src="{{ $cover }}" alt="{{ $shop->name }}" class="h-52 w-full object-cover">
                    @else
                        <div class="h-52 bg-gradient-to-r from-[#19312a] to-emerald-800"></div>
                    @endif
                    <div class="p-5">
                        <h2 class="text-xl font-bold">{{ $shop->name }}</h2>
                        @if($rating)
                            <p class="mt-1 text-sm text-amber-400">{{ number_format((float) $rating, 1) }} ★</p>
                        @endif
                        <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                            <div><dt class="text-zinc-500">Google Review Link</dt><dd class="mt-1 break-all">{{ $shop->google_review_url ?: 'Not set' }}</dd></div>
                            <div><dt class="text-zinc-500">Location</dt><dd class="mt-1">{{ $shop->formatted_address ?: $shop->address ?: 'Not set' }}</dd></div>
                            <div class="sm:col-span-2"><dt class="text-zinc-500">Description</dt><dd class="mt-1">{{ $shop->description ?: 'Not set' }}</dd></div>
                        </dl>
                    </div>
                </section>

                <section class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-bold">Recent Review Activities</h2>
                        <span class="text-sm text-zinc-500">View All Reviews</span>
                    </div>
                    <div class="mt-4 space-y-3">
                        @forelse($shop->reviews as $review)
                            <div class="rounded-xl border border-zinc-200 p-4 dark:border-white/10">
                                <p class="text-sm font-semibold">{{ $review->author_name }} <span class="text-amber-400">{{ str_repeat('★', (int) $review->rating) }}</span></p>
                                <p class="mt-1 text-sm text-zinc-500">{{ $review->body ?: 'No review text.' }}</p>
                            </div>
                        @empty
                            <p class="rounded-xl bg-zinc-50 p-5 text-sm text-zinc-500 dark:bg-[#09130f]">No review activity yet.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <div class="space-y-5">
                <section class="rounded-2xl border border-zinc-200 bg-white p-5 text-center dark:border-white/10 dark:bg-[#0E241B]">
                    <h2 class="text-lg font-bold">Customer QR Code</h2>
                    <div class="mx-auto mt-4 max-w-[220px] [&_svg]:h-auto [&_svg]:w-full">{!! $qrSvg !!}</div>
                    <p class="mt-3 text-sm text-zinc-500">{{ $stats['scans'] }} scans</p>
                    <a href="{{ route('dashboard.shops.qr.download', $shop) }}" class="mt-4 block rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white">Download PNG</a>
                </section>

                <section class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
                    <h2 class="text-lg font-bold">Quick Actions</h2>
                    <div class="mt-4 space-y-2">
                        <a href="{{ route('dashboard.shops.edit', $shop) }}" class="block rounded-lg border border-zinc-200 px-3 py-2 text-sm dark:border-white/10">Edit Shop</a>
                        <a href="{{ route('dashboard.shops.edit', $shop) }}#location" class="block rounded-lg border border-zinc-200 px-3 py-2 text-sm dark:border-white/10">Manage Location</a>
                        @if($shop->status === 'active')
                            <a href="{{ route('shops.show', $shop) }}" target="_blank" class="block rounded-lg border border-zinc-200 px-3 py-2 text-sm dark:border-white/10">Open Public Page</a>
                        @endif
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-layouts::app>
