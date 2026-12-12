<x-layouts::public :title="$shop->name" nav-active="explore">
    @php
        $categoryImages = [
            'restaurants' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=85',
            'beauty-wellness' => 'https://images.unsplash.com/photo-1600334129128-685c5582fd35?auto=format&fit=crop&w=1200&q=85',
            'retail' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1200&q=85',
        ];
        $heroImage = $shop->cover_photo
            ?: $shop->photos->first()?->url
            ?: ($categoryImages[$shop->category->slug] ?? $categoryImages['restaurants']);
        $galleryPhotos = $shop->photos->reject(fn ($photo) => $photo->url === $heroImage)->take(3);
        $mapsUrl = $shop->google_maps_url
            ?: ($shop->address ? 'https://www.google.com/maps/search/?api=1&query='.urlencode($shop->address) : null);
        $ratingCount = $shop->latestRating?->review_count ?? $shop->reviews_count;
    @endphp

    <div class="min-h-screen bg-[#f7f8f4] text-[#19312a] dark:bg-brand-dark dark:text-zinc-100">
        <div class="mx-auto max-w-7xl px-4 pb-16 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="grid items-start gap-8 md:grid-cols-[minmax(0,1.05fr)_minmax(18rem,.95fr)] md:gap-8 lg:gap-10">
                <main class="min-w-0">
                    @if($shop->address)
                        <p class="font-editorial text-sm text-brand sm:text-base">{{ $shop->address }}</p>
                    @endif
                    <p class="mt-2 text-xs font-semibold uppercase tracking-[0.16em] text-zinc-500 dark:text-zinc-400">{{ $shop->category->name }}</p>
                    <h1 class="font-editorial mt-1 text-4xl leading-tight tracking-tight text-zinc-900 dark:text-zinc-100 sm:text-5xl">{{ $shop->name }}</h1>
                    @if($shop->description)
                        <p class="mt-3 max-w-2xl text-sm leading-6 text-zinc-700 dark:text-zinc-300">{{ $shop->description }}</p>
                    @endif

                    @if($galleryPhotos->isNotEmpty())
                        <div class="mt-6 grid grid-cols-3 gap-3">
                            @foreach($galleryPhotos as $photo)
                                <a href="{{ $photo->url }}" target="_blank" rel="noopener noreferrer" class="group aspect-square overflow-hidden rounded-xl border border-zinc-300/80 bg-zinc-200 dark:border-white/15 dark:bg-white/10">
                                    <img src="{{ $photo->url }}" alt="{{ $shop->name }} photo" class="size-full object-cover transition-transform duration-300 group-hover:scale-105" loading="lazy">
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <section class="mt-8">
                        <h2 class="font-editorial text-2xl text-zinc-900 dark:text-zinc-100">About us</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-zinc-700 dark:text-zinc-300">{{ $shop->about ?: ($shop->overview ?: $shop->description) }}</p>
                    </section>

                    @if($shop->items->isNotEmpty())
                        <section class="mt-9">
                            <h2 class="font-editorial text-2xl text-zinc-900 dark:text-zinc-100">Services &amp; products</h2>
                            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                @foreach($shop->items as $item)
                                    <article class="rounded-xl border border-zinc-300/80 bg-white p-4 dark:border-white/20 dark:bg-[#1b2921]">
                                        <div class="flex items-start justify-between gap-3">
                                            <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $item->name }}</h3>
                                            @if($item->price_label || $item->price)
                                                <span class="shrink-0 text-xs font-semibold text-brand">{{ $item->price_label ?: '₱'.number_format((float) $item->price, 2) }}</span>
                                            @endif
                                        </div>
                                        @if($item->description)
                                            <p class="mt-2 text-xs leading-5 text-zinc-600 dark:text-zinc-300">{{ $item->description }}</p>
                                        @endif
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <section class="mt-10 border-t border-zinc-300/80 pt-6 dark:border-white/15">
                        <div class="flex flex-wrap items-end justify-between gap-3">
                            <div>
                                <p class="font-editorial text-lg text-brand">Reviews</p>
                                <h2 class="font-editorial text-2xl text-zinc-900 dark:text-zinc-100">From the community</h2>
                            </div>
                            @if($shop->latestRating)
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">
                                        {{ number_format((float) $shop->latestRating->rating, 1) }}
                                        <span class="text-brand-gold" aria-label="out of 5 stars">★★★★★</span>
                                    </p>
                                    <p class="text-[11px] text-zinc-500 dark:text-zinc-400">{{ number_format($ratingCount) }} Google reviews</p>
                                </div>
                            @else
                                <p class="text-xs text-zinc-500 dark:text-zinc-400">No rating yet</p>
                            @endif
                        </div>

                        @if($shop->reviews->isNotEmpty())
                            <div class="mt-4 divide-y divide-zinc-300/70 dark:divide-white/10">
                                @foreach($shop->reviews as $review)
                                    <article class="py-4 first:pt-0">
                                        <div class="flex items-center justify-between gap-3">
                                            <h3 class="text-xs font-semibold text-zinc-900 dark:text-zinc-100">{{ $review->author_name }}</h3>
                                            <div class="flex shrink-0 items-center gap-2">
                                                <span class="text-[10px] tracking-wide text-brand-gold" aria-label="{{ $review->rating }} out of 5 stars">{{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', max(0, 5 - (int) $review->rating)) }}</span>
                                                @if($review->reviewed_at)
                                                    <time datetime="{{ $review->reviewed_at->toDateString() }}" class="text-[10px] text-zinc-500 dark:text-zinc-400">{{ $review->reviewed_at->format('M j, Y') }}</time>
                                                @endif
                                            </div>
                                        </div>
                                        @if($review->body)
                                            <p class="mt-2 text-xs leading-5 text-zinc-600 dark:text-zinc-300">{{ $review->body }}</p>
                                        @endif
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <p class="mt-4 text-xs leading-5 text-zinc-600 dark:text-zinc-300">This shop hasn’t added any visitor reviews yet.</p>
                        @endif

                        <a href="{{ route('review.redirect', ['token' => $shop->qr_token, 'source' => 'direct']) }}" class="mt-5 inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-brand px-5 py-3 text-xs font-bold text-brand-dark transition-colors hover:bg-brand/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 dark:focus-visible:ring-offset-brand-dark sm:w-auto">
                            Leave a review
                        </a>
                    </section>
                </main>

                <aside class="min-w-0 space-y-4 lg:sticky lg:top-24">
                    <section class="overflow-hidden rounded-2xl border border-zinc-300/80 bg-white dark:border-white/20 dark:bg-[#1b2921]">
                        <div class="aspect-[1.55] overflow-hidden bg-zinc-200 dark:bg-white/10">
                            <img src="{{ $heroImage }}" alt="{{ $shop->name }}" class="size-full object-cover">
                        </div>
                        <div class="p-4">
                            <h2 class="font-editorial text-lg text-zinc-900 dark:text-zinc-100">Visit {{ $shop->name }}</h2>
                            <dl class="mt-3 space-y-3 text-xs">
                                @if($shop->address)
                                    <div>
                                        <dt class="font-semibold text-brand">Address</dt>
                                        <dd class="mt-0.5 text-zinc-600 dark:text-zinc-300">{{ $shop->address }}</dd>
                                    </div>
                                @endif
                                <div>
                                    <dt class="font-semibold text-brand">Category</dt>
                                    <dd class="mt-0.5 text-zinc-600 dark:text-zinc-300">{{ $shop->category->name }}</dd>
                                </div>
                            </dl>
                            @if($shop->website_url)
                                <a href="{{ $shop->website_url }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex min-h-10 w-full items-center justify-center rounded-lg bg-brand px-4 py-2 text-xs font-bold text-brand-dark transition-colors hover:bg-brand/90">
                                    Visit official website
                                </a>
                            @endif
                            @if($mapsUrl)
                                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex min-h-10 w-full items-center justify-center rounded-lg border border-zinc-300 px-4 py-2 text-xs font-semibold text-zinc-700 transition-colors hover:border-brand hover:text-brand dark:border-white/20 dark:text-zinc-200">
                                    Open Google Maps
                                </a>
                            @endif
                        </div>
                    </section>

                    @if($shop->address || $mapsUrl)
                        <section class="overflow-hidden rounded-2xl border border-zinc-300/80 bg-white dark:border-white/20 dark:bg-[#1b2921]">
                            <div class="relative flex min-h-48 flex-col items-center justify-center overflow-hidden bg-[radial-gradient(ellipse_at_top_right,_rgba(29,194,108,.18),_transparent_60%)] px-6 py-7 text-center">
                                <span class="absolute -left-8 -top-8 size-36 rounded-full border border-brand/15" aria-hidden="true"></span>
                                <span class="absolute -bottom-16 -right-8 size-48 rounded-full border border-brand/15" aria-hidden="true"></span>
                                <svg class="relative size-8 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                <p class="relative mt-3 text-xs font-semibold uppercase tracking-[0.14em] text-brand">Find us</p>
                                @if($shop->address)
                                    <p class="relative mt-1 max-w-xs text-sm text-zinc-700 dark:text-zinc-200">{{ $shop->address }}</p>
                                @endif
                            </div>
                            @if($mapsUrl)
                                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="flex min-h-10 items-center justify-center bg-brand px-4 py-2 text-xs font-bold text-brand-dark transition-colors hover:bg-brand/90">
                                    Open Google Maps
                                </a>
                            @endif
                        </section>
                    @endif
                </aside>
            </div>
        </div>
    </div>
</x-layouts::public>
