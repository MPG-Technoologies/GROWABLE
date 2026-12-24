<x-layouts::app :title="__('My Shops')">
    <div class="flex flex-col gap-6">
        @if(session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif

        <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
            <section class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
                <h1 class="text-2xl font-bold">My Shops</h1>
                <div class="mt-5 space-y-3">
                    @forelse($shops as $shop)
                        <div class="flex flex-col gap-3 rounded-xl border border-zinc-200 p-4 sm:flex-row sm:items-center sm:justify-between dark:border-white/10">
                            <div>
                                <p class="font-bold">{{ $shop->name }}</p>
                                <p class="mt-1 text-sm text-zinc-500">{{ $shop->category?->name }} · {{ $shop->city?->name ?: 'City not set' }} · {{ $shop->country?->name ?: 'Country not set' }}</p>
                                <p class="mt-1 text-sm text-zinc-500">{{ ucfirst($shop->status) }} · {{ number_format((float) ($shop->latestRating?->rating ?? 0), 1) }} ★</p>
                            </div>
                            <a href="{{ route('dashboard.shops.edit', $shop) }}" class="rounded-lg bg-[#19312a] px-4 py-2 text-center text-sm font-bold text-white">Edit</a>
                        </div>
                    @empty
                        <div class="rounded-xl bg-zinc-50 px-5 py-10 text-center text-sm text-zinc-500 dark:bg-[#0A120E]">Create your first shop to get started.</div>
                    @endforelse
                </div>
            </section>

        </div>
    </div>
</x-layouts::app>
