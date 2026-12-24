<x-layouts::public title="Shops and Businesses" nav-active="explore">
    @php
        $categoryImages = [
            'restaurants' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=900&q=85',
            'beauty-wellness' => 'https://images.unsplash.com/photo-1600334129128-685c5582fd35?auto=format&fit=crop&w=900&q=85',
            'retail' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=900&q=85',
        ];
    @endphp

    <div class="min-h-screen bg-[#f7f8f4] text-[#19312a] dark:bg-brand-dark dark:text-zinc-100">
        <section id="services" class="scroll-mt-24 mx-auto max-w-7xl px-4 pb-14 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="mb-6">
                <p class="font-editorial text-lg leading-tight text-brand sm:text-xl">Shops and Businesses</p>
                <h1 class="font-editorial mt-0.5 text-[2.4rem] leading-[1.05] tracking-tight text-zinc-900 dark:text-zinc-100 sm:text-5xl">
                    search and discover
                </h1>
            </div>

            <form action="{{ route('shops.index') }}" method="GET" class="grid gap-2 sm:grid-cols-2 md:grid-cols-[8.5rem_10rem_minmax(0,1fr)]">
                <label class="relative">
                    <span class="sr-only">Minimum rating</span>
                    <select name="rating" class="h-11 w-full appearance-none rounded-full border border-zinc-300 bg-white px-4 pr-9 text-xs font-medium text-zinc-800 outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/20 dark:border-white/15 dark:bg-[#1b2921] dark:text-zinc-100">
                        <option value="">Rating</option>
                        <option value="4.5" @selected(request('rating') === '4.5')>4.5+ stars</option>
                        <option value="4" @selected(request('rating') === '4')>4+ stars</option>
                    </select>
                    <svg class="pointer-events-none absolute right-3 top-1/2 size-3.5 -translate-y-1/2 text-zinc-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                </label>

                <label class="relative">
                    <span class="sr-only">Category</span>
                    <select name="category" class="h-11 w-full appearance-none rounded-full border border-zinc-300 bg-white px-4 pr-9 text-xs font-medium text-zinc-800 outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/20 dark:border-white/15 dark:bg-[#1b2921] dark:text-zinc-100">
                        <option value="">All categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <svg class="pointer-events-none absolute right-3 top-1/2 size-3.5 -translate-y-1/2 text-zinc-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                </label>

                <label class="flex h-11 min-w-0 items-center rounded-full border border-zinc-300 bg-white pl-4 pr-1.5 transition focus-within:border-brand focus-within:ring-2 focus-within:ring-brand/20 dark:border-white/15 dark:bg-[#1b2921]">
                    <span class="sr-only">Search shops, businesses, or places</span>
                    <input
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search stores, businesses, restaurants..."
                        class="min-w-0 flex-1 border-0 bg-transparent text-xs text-zinc-900 outline-none placeholder:text-zinc-500 focus:ring-0 dark:text-zinc-100 dark:placeholder:text-zinc-400"
                    >
                    <button type="submit" aria-label="Search" class="grid size-8 shrink-0 place-items-center rounded-full text-zinc-700 transition hover:bg-zinc-100 hover:text-brand dark:text-zinc-200 dark:hover:bg-white/10">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    </button>
                </label>
            </form>

            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 md:gap-6">
                @forelse($shops as $shop)
                    @php
                        $shopImage = $shop->cover_photo
                            ?: $shop->photos->first()?->url
                            ?: ($categoryImages[$shop->category->slug] ?? $categoryImages['restaurants']);
                    @endphp

                    <article class="group min-w-0 overflow-hidden rounded-2xl border border-zinc-300/80 bg-white transition-transform duration-300 hover:-translate-y-1 dark:border-white/25 dark:bg-[#1b2921]">
                        <a href="{{ route('shops.show', $shop) }}" class="m-1 block aspect-[1.55] overflow-hidden rounded-xl bg-zinc-200 dark:bg-white/10">
                            <img
                                src="{{ $shopImage }}"
                                alt="{{ $shop->name }}"
                                class="size-full object-cover transition-transform duration-500 group-hover:scale-105"
                                loading="lazy"
                            >
                        </a>
                        <div class="px-3 pb-3 pt-2">
                            <div class="flex items-center justify-between gap-3">
                                <h2 class="truncate text-xs font-semibold text-zinc-900 dark:text-zinc-100 sm:text-sm">{{ $shop->name }}</h2>
                                <span class="shrink-0 text-[9px] font-medium text-brand sm:text-[10px]">{{ $shop->category->name }}</span>
                            </div>
                            <p class="mt-1 line-clamp-2 min-h-7 text-[10px] leading-relaxed text-zinc-600 dark:text-zinc-300">{{ $shop->description }}</p>
                            <div class="mt-2.5 flex items-center justify-between gap-2 text-[9px] sm:text-[10px]">
                                <a href="{{ route('shops.show', $shop) }}" class="shrink-0 font-semibold text-brand transition-colors hover:text-brand/80">
                                    View shop <span aria-hidden="true">→</span>
                                </a>
                                <span class="truncate text-right text-zinc-500 dark:text-zinc-400">{{ $shop->address ?: $shop->category->name }}</span>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-zinc-300/80 bg-white p-8 text-sm text-zinc-600 dark:border-white/20 dark:bg-[#1b2921] dark:text-zinc-300 md:col-span-3">
                        No shops match your search. Try another category or search term.
                    </div>
                @endforelse
            </div>

            @if($shops->hasPages())
                <div class="mt-8">{{ $shops->links() }}</div>
            @endif
        </section>
    </div>
</x-layouts::public>
