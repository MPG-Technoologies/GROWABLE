<x-layouts::public title="Local places, worth knowing." nav-active="home">
    @php
        $featuredShop = $shops->first();
        $neighborShop = $shops->skip(1)->first() ?? $featuredShop;
        $reviewedShops = $shops->filter(fn ($shop) => $shop->latestReview)->take(4);
        $categoryImages = [
            'restaurants' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=900&q=85',
            'beauty-wellness' => 'https://images.unsplash.com/photo-1600334129128-685c5582fd35?auto=format&fit=crop&w=900&q=85',
            'retail' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=900&q=85',
        ];
        $featuredImage = $featuredShop?->cover_photo ?: $featuredShop?->photos->first()?->url;
        $neighborImage = $neighborShop?->cover_photo ?: $neighborShop?->photos->first()?->url;
        $featuredFallback = $categoryImages[$featuredShop?->category->slug ?? ''] ?? $categoryImages['restaurants'];
        $neighborFallback = $categoryImages[$neighborShop?->category->slug ?? ''] ?? $categoryImages['restaurants'];
    @endphp

    <section class="relative overflow-hidden pb-10 pt-8 sm:pb-12 lg:pb-14 lg:pt-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-8 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-6">
                    <p class="mb-2 font-editorial text-sm text-brand-gold">Be found. Be loved.</p>
                    <h1 class="font-editorial max-w-xl text-[3.25rem] font-medium leading-[.94] tracking-[-.045em] text-zinc-900 dark:text-white sm:text-6xl lg:text-[4.5rem]">
                        Local places,<br>
                        <span class="font-medium italic text-brand">worth knowing.</span>
                    </h1>
                    <p class="mt-5 max-w-lg text-sm leading-6 text-zinc-600 dark:text-zinc-300 sm:text-base">
                        Explore trusted neighborhood businesses, discover what they offer, and share honest reviews with your community.
                    </p>

                    <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-xs text-zinc-500 dark:text-zinc-400 sm:text-sm">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="text-brand-gold" aria-hidden="true">★</span>
                            Reviews from real visitors
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="size-4 text-brand" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 2a4 4 0 0 0-4 4v1H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-1V6a4 4 0 0 0-4-4Zm-2 5V6a2 2 0 1 1 4 0v1H8Z"/></svg>
                            Trusted local businesses
                        </span>
                    </div>

                    <a href="{{ route('shops.index') }}" class="mt-6 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand px-6 py-3 text-sm font-bold uppercase tracking-wide text-brand-dark transition-colors hover:bg-brand/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 dark:focus-visible:ring-offset-brand-dark sm:max-w-md">
                        Discover businesses
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    </a>
                </div>

                <div class="lg:col-span-6">
                    <div class="mx-auto max-w-xl lg:ml-auto">
                        <p class="font-editorial mb-2 text-lg text-zinc-900 dark:text-zinc-100">Today’s top pick</p>
                        <div class="relative aspect-[4/3]  overflow-hidden rounded-2xl border border-zinc-300/70 bg-zinc-200 dark:border-white/20 dark:bg-white/5">
                            <img
                                src="{{ $featuredImage ?: $featuredFallback }}"
                                alt="{{ $featuredShop?->name ?: 'A welcoming neighborhood cafe' }}"
                                class="size-full object-cover"
                                fetchpriority="high"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-black/10"></div>
                            <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-[10px] font-semibold text-zinc-900 shadow-sm">
                                {{ $featuredShop?->category->name ?: 'Coffee and dining' }}
                            </span>
                            @if($featuredShop)
                                <div class="absolute bottom-4 left-4 text-white">
                                    <p class="font-editorial text-xl">{{ $featuredShop->name }}</p>
                                    <p class="mt-0.5 text-xs text-white/80">{{ $featuredShop->address ?: $featuredShop->category->name }}</p>
                                </div>
                            @endif
                        </div>

                        <a href="{{ $neighborShop ? route('shops.show', $neighborShop) : route('shops.index') }}" class="relative z-9 -mt-10 ml-auto flex w-[min(82%,22rem)] items-center gap-3 rounded-2xl border border-zinc-300/70 bg-white/95 p-2.5 shadow-xl backdrop-blur transition-transform hover:-translate-y-1 dark:border-white/20 dark:bg-[#1c2921]/95 sm:-mt-12">
                            <div class="h-[4.5rem] w-28 shrink-0 overflow-hidden rounded-xl bg-zinc-200 dark:bg-white/10">
                                <img src="{{ $neighborImage ?: $neighborFallback }}" alt="{{ $neighborShop?->name ?: 'Local favorite' }}" class="size-full object-cover" loading="lazy">
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-zinc-900 dark:text-zinc-100">{{ $neighborShop?->name ?: 'Local favorites' }}</p>
                                <p class="mt-0.5 text-[10px] text-zinc-500 dark:text-zinc-400">Handpicked near you</p>
                            </div>
                            <span class="shrink-0 text-[10px] font-semibold text-brand">Explore →</span>
                        </a>

                        <div class="relative z-9 -mt-3 ml-2 flex w-fit items-center gap-2 rounded-xl border border-zinc-500/60 bg-zinc-800/95 px-3 py-2 text-white shadow-lg sm:-mt-4">
                            <div>
                                <p class="text-[9px] text-zinc-300">Highly rated</p>
                                @if($featuredShop?->latestRating)
                                    <p class="text-xs font-semibold">{{ number_format((float) $featuredShop->latestRating->rating, 1) }} <span class="text-brand-gold">★★★★★</span></p>
                                @else
                                    <p class="text-xs font-semibold">Discover a local favorite</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-zinc-200/80 py-6 dark:border-white/10">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-5 px-4 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:gap-7 lg:px-8">
            @forelse($reviewedShops as $shop)
                @php($review = $shop->latestReview)
                <article class="min-w-0 border-b border-zinc-200/80 pb-4 last:border-0 dark:border-white/10 sm:border-0 sm:pb-0">
                    <div class="flex items-center justify-between gap-2">
                        <p class="truncate text-xs font-semibold text-zinc-800 dark:text-zinc-100">{{ $review->author_name }}</p>
                        <span class="shrink-0 text-[10px] font-semibold text-zinc-500 dark:text-zinc-400">{{ number_format((float) $review->rating, 1) }} <span class="text-brand-gold">{{ str_repeat('★', (int) $review->rating) }}</span></span>
                    </div>
                    @if($review->body)
                        <p class="mt-2 line-clamp-3 text-[10px] leading-relaxed text-zinc-500 dark:text-zinc-400">{{ $review->body }}</p>
                    @else
                        <p class="mt-2 text-[10px] italic text-zinc-500 dark:text-zinc-400">This visitor left a {{ $review->rating }}-star rating.</p>
                    @endif
                    <div class="mt-3 flex items-center justify-between gap-2 text-[9px] text-zinc-500 dark:text-zinc-500">
                        <span class="truncate">Review for {{ $shop->name }}</span>
                        <a href="{{ route('shops.show', $shop) }}" class="shrink-0 font-semibold text-brand hover:underline">View shop →</a>
                    </div>
                </article>
            @empty
                <div class="sm:col-span-2 lg:col-span-4">
                    <p class="text-center text-xs text-zinc-500 dark:text-zinc-400">Real reviews from local visitors will appear here as businesses join Growable.</p>
                </div>
            @endforelse
        </div>
    </section>

    <section id="featured-shops" class="scroll-mt-24 py-12 sm:py-14 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex items-end justify-between gap-4">
                <div>
                    <p class="font-editorial text-lg leading-tight text-brand">Top places</p>
                    <h2 class="font-editorial text-2xl leading-tight text-zinc-900 dark:text-zinc-100 sm:text-3xl">highly reviewed</h2>
                </div>
                <a href="{{ route('shops.index') }}" class="shrink-0 text-xs font-medium text-brand transition-colors hover:text-brand/80 sm:text-sm">
                    Explore all shops <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($shops as $shop)
                    <article class="group overflow-hidden rounded-2xl border border-zinc-300/80 bg-white transition-transform duration-300 hover:-translate-y-1 dark:border-white/30 dark:bg-[#1b2921]">
                        <a href="{{ route('shops.show', $shop) }}" class="block overflow-hidden rounded-2xl p-1.5 pb-0">
                            <div class="h-44 overflow-hidden rounded-xl bg-zinc-200 dark:bg-white/10 sm:h-48">
                                <img
                                    src="{{ $shop->cover_photo ?: ($shop->photos->first()?->url ?: ($categoryImages[$shop->category->slug] ?? $categoryImages['restaurants'])) }}"
                                    alt="{{ $shop->name }}"
                                    class="size-full object-cover transition-transform duration-500 group-hover:scale-105"
                                    loading="lazy"
                                >
                            </div>
                        </a>
                        <div class="p-3 pt-2.5">
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="truncate text-xs font-semibold text-zinc-900 dark:text-zinc-100">{{ $shop->name }}</h3>
                                <span class="shrink-0 text-[9px] font-medium text-brand">{{ $shop->category->name }}</span>
                            </div>
                            <p class="mt-1 line-clamp-2 min-h-7 text-[10px] leading-relaxed text-zinc-500 dark:text-zinc-400">{{ $shop->description }}</p>
                            <div class="mt-2.5 flex items-center justify-between gap-2 text-[9px]">
                                <a href="{{ route('shops.show', $shop) }}" class="font-semibold text-brand transition-transform group-hover:translate-x-0.5">View shop →</a>
                                <span class="truncate text-zinc-500 dark:text-zinc-400">{{ $shop->address ?: $shop->category->name }}</span>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-zinc-200 p-8 text-sm text-zinc-600 dark:border-white/10 dark:text-zinc-300">
                        No shops have been added yet. Check back soon.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="why-growable" class="scroll-mt-24 border-t border-zinc-200 bg-zinc-50 py-12 dark:border-white/10 dark:bg-brand-dark/80 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-7">
                <p class="font-editorial text-lg leading-tight text-brand">Why Growable</p>
                <h2 class="font-editorial text-2xl leading-tight text-zinc-900 dark:text-zinc-100 sm:text-3xl">Built to help neighborhood gems thrive.</h2>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6">
                <article class="rounded-2xl border border-zinc-300/80 bg-white p-5 dark:border-white/30 dark:bg-[#1b2921] sm:p-6">
                    <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Curated local discovery</h3>
                    <p class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300">Find independent cafes, studios, makers, and neighborhood staples worth getting to know.</p>
                </article>
                <article class="rounded-2xl border border-zinc-300/80 bg-white p-5 dark:border-white/30 dark:bg-[#1b2921] sm:p-6">
                    <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Thoughtful community reviews</h3>
                    <p class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300">Discover honest recommendations and share your favorite places with the people around you.</p>
                </article>
                <article class="rounded-2xl border border-zinc-300/80 bg-white p-5 dark:border-white/30 dark:bg-[#1b2921] sm:p-6">
                    <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Direct shop connection</h3>
                    <p class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300">Explore shop details and connect directly with small businesses in your neighborhood.</p>
                </article>
            </div>
        </div>
    </section>
</x-layouts::public>
