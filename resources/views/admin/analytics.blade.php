<x-layouts::app :title="__('Admin Analytics')">
    <div class="space-y-6">
        <h1 class="text-3xl font-bold">Platform analytics</h1>
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            @foreach(['shops' => 'Shops', 'clients' => 'Clients', 'views' => 'Views', 'scans' => 'QR scans', 'redirects' => 'Redirects'] as $key => $label)
                <div class="rounded-2xl border border-zinc-200 p-5 dark:border-white/10"><p class="text-sm text-zinc-500">{{ $label }}</p><p class="mt-2 text-3xl font-bold">{{ $counts[$key] }}</p></div>
            @endforeach
        </div>
        <div class="grid gap-5 lg:grid-cols-2">
            <section class="rounded-2xl border border-zinc-200 p-5 dark:border-white/10">
                <h2 class="text-xl font-bold">Most active shops</h2>
                <div class="mt-4 space-y-2">
                    @foreach($mostActive as $shop)<div class="flex justify-between rounded-lg bg-zinc-50 px-3 py-2 dark:bg-[#09130f]"><span>{{ $shop->name }}</span><span class="text-zinc-500">{{ $shop->events_count }} events</span></div>@endforeach
                </div>
            </section>
            <section class="rounded-2xl border border-zinc-200 p-5 dark:border-white/10">
                <h2 class="text-xl font-bold">Rating distribution</h2>
                <div class="mt-4 space-y-2">
                    @foreach($ratingDistribution as $rating => $count)<div class="flex justify-between rounded-lg bg-zinc-50 px-3 py-2 dark:bg-[#09130f]"><span>{{ $rating }} ★</span><span>{{ $count }}</span></div>@endforeach
                </div>
            </section>
        </div>
    </div>
</x-layouts::app>
