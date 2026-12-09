<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        @if(session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif

        <div>
            <p class="text-sm text-zinc-500">Welcome back, {{ auth()->user()->name }}</p>
            <h1 class="mt-1 text-3xl font-bold">Your overview</h1>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]"><p class="text-sm text-zinc-500">My shops</p><p class="mt-2 text-4xl font-bold">{{ $stats['shops'] }}</p></div>
            <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]"><p class="text-sm text-zinc-500">Profile views</p><p class="mt-2 text-4xl font-bold">{{ $stats['views'] }}</p></div>
            <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]"><p class="text-sm text-zinc-500">Google redirects</p><p class="mt-2 text-4xl font-bold">{{ $stats['redirects'] }}</p></div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
            <section class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
                <div class="flex items-center justify-between"><h2 class="text-xl font-bold">Your shops</h2></div>
                <div class="mt-5 space-y-3">
                    @forelse($shops as $shop)
                        <a href="{{ route('shops.show', $shop) }}" class="flex items-center justify-between rounded-xl border border-zinc-200 p-4 hover:border-zinc-400 dark:border-white/10 dark:hover:border-white/25">
                            <div><p class="font-bold">{{ $shop->name }}</p><p class="mt-1 text-sm text-zinc-500">{{ $shop->category->name }} · {{ ucfirst($shop->status) }}</p></div>
                            <span class="rounded-full bg-zinc-100 px-3 py-1 text-sm font-bold dark:bg-[#143628]">{{ number_format((float) ($shop->latestRating?->rating ?? 0), 1) }} ★</span>
                        </a>
                    @empty
                        <div class="rounded-xl bg-zinc-50 px-5 py-10 text-center text-sm text-zinc-500 dark:bg-[#0A120E]">Create your first shop to get started.</div>
                    @endforelse
                </div>
            </section>

            <section class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
                <h2 class="text-xl font-bold">Create a shop</h2>
                <form method="POST" action="{{ route('dashboard.shops.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <div><label class="mb-1 block text-sm font-medium" for="name">Shop name</label><input id="name" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border border-zinc-300 px-3 py-2.5 dark:border-white/15 dark:bg-[#0A120E]"></div>
                    <div><label class="mb-1 block text-sm font-medium" for="category_id">Category</label><select id="category_id" name="category_id" required class="w-full rounded-lg border border-zinc-300 px-3 py-2.5 dark:border-white/15 dark:bg-[#0A120E]"><option value="">Choose category</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
                    <div><label class="mb-1 block text-sm font-medium" for="address">Address</label><input id="address" name="address" value="{{ old('address') }}" class="w-full rounded-lg border border-zinc-300 px-3 py-2.5 dark:border-white/15 dark:bg-[#0A120E]"></div>
                    <div><label class="mb-1 block text-sm font-medium" for="description">Description</label><textarea id="description" name="description" rows="3" class="w-full rounded-lg border border-zinc-300 px-3 py-2.5 dark:border-white/15 dark:bg-[#0A120E]">{{ old('description') }}</textarea></div>
                    <button class="w-full rounded-lg bg-[#19312a] px-4 py-3 font-bold text-white">Create shop</button>
                </form>
            </section>
        </div>
    </div>
</x-layouts::app>
