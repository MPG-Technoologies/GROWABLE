<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Growable — Local places, worth knowing.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500;1,9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
    <style>
        :root { --growable-serif: "Fraunces", Georgia, serif; }
        body { font-family: "Plus Jakarta Sans", sans-serif; }
        .font-editorial { font-family: var(--growable-serif); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { scrollbar-width: none; }
    </style>
</head>
<body class="min-h-screen antialiased">

    {{-- HEADER --}}
    <flux:header sticky>
        <flux:navbar class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <flux:brand href="{{ route('home') }}">
                <span class="grid size-9 place-items-center rounded-full bg-accent text-accent-foreground shadow-sm">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/></svg>
                </span>
                <span class="text-xl font-bold tracking-tight">Growable</span>
            </flux:brand>

            <flux:spacer />

            <div class="hidden items-center gap-7 md:flex">
                <a href="{{ route('shops.index') }}" class="text-sm font-medium transition-colors hover:text-accent">Explore</a>
                <a href="#categories" class="text-sm font-medium transition-colors hover:text-accent">Categories</a>
                <a href="#why-growable" class="text-sm font-medium transition-colors hover:text-accent">About</a>
            </div>

            <flux:spacer />

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                @include('partials.theme-toggle')
                @auth
                    <flux:button href="{{ route('dashboard') }}" variant="primary">Dashboard</flux:button>
                @else
                    <flux:button href="{{ route('login') }}" variant="ghost" class="hidden sm:inline-flex">Sign in</flux:button>
                    <flux:button href="{{ route('register') }}" variant="primary">Join Growable</flux:button>
                @endauth
            </div>
        </flux:navbar>
    </flux:header>

    <main>

        {{-- HERO --}}
        <section class="relative overflow-hidden pb-14 pt-10 lg:pb-20 lg:pt-16">
            <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:gap-10 lg:px-8">
                <div class="space-y-6 lg:col-span-7">
                    <flux:badge color="orange" size="sm" class="rounded-full">Find your next favorite</flux:badge>

                    <h1 class="font-editorial max-w-2xl text-[2.75rem] font-semibold leading-[1.08] tracking-tight sm:text-6xl lg:text-[4.25rem]">
                        Local places,<br>
                        <span class="font-medium italic text-accent">worth knowing.</span>
                    </h1>

                    <flux:text size="lg" class="max-w-xl leading-relaxed">
                        Explore trusted neighborhood businesses, discover what they offer, and share honest reviews with your community in just a few taps.
                    </flux:text>

                    <form action="{{ route('shops.index') }}" method="GET">
                        <flux:fieldset class="flex flex-col gap-2 sm:flex-row sm:items-center">
                            <div class="flex min-w-0 flex-1 items-center gap-3">
                                <flux:icon.magnifying-glass class="size-5 shrink-0 text-zinc-400" />
                                <flux:input
                                    type="search"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Search shops, cafes, spas, or services..."
                                    class="border-0 bg-transparent shadow-none focus:ring-0"
                                />
                            </div>
                            <flux:select name="category" class="sm:w-auto">
                                <flux:select.option value="">All categories</flux:select.option>
                                @foreach($categories as $category)
                                    <flux:select.option value="{{ $category->slug }}" :selected="request('category') === $category->slug">{{ $category->name }}</flux:select.option>
                                @endforeach
                            </flux:select>
                            <flux:button type="submit" variant="primary">Search</flux:button>
                        </flux:fieldset>
                    </form>

                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 pt-1">
                        <flux:text size="sm" class="inline-flex items-center gap-1.5">
                            <svg class="size-4 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                            Locally owned shops
                        </flux:text>
                        <flux:text size="sm" class="inline-flex items-center gap-1.5">
                            <svg class="size-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            Reviews from real visitors
                        </flux:text>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="relative mx-auto max-w-md lg:max-w-none">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-[2rem] border border-zinc-200 shadow-lg transition-transform duration-500 hover:scale-[1.01] dark:border-zinc-700">
                            <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1000&q=85" alt="Sunlit neighborhood cafe" class="size-full object-cover" fetchpriority="high">
                            <div class="absolute inset-0 bg-gradient-to-tr from-black/50 via-black/10 to-transparent"></div>
                            <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1.5 text-xs font-semibold text-zinc-800 shadow-sm backdrop-blur-md">A little closer to local</span>
                            <div class="absolute bottom-5 left-5 text-white">
                                <p class="text-xs font-medium uppercase tracking-widest text-white/70">Discover something good</p>
                                <p class="font-editorial mt-1 text-2xl font-medium">Around the corner.</p>
                            </div>
                        </div>

                        <a href="{{ route('shops.index') }}" class="relative z-10 -mt-14 ml-3 block w-60 rounded-2xl border border-zinc-200 bg-white p-3.5 shadow-lg transition-transform duration-300 hover:-translate-y-1 dark:border-zinc-700 dark:bg-zinc-900 sm:-ml-6 sm:w-64">
                            <div class="mb-3 h-24 overflow-hidden rounded-xl">
                                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=600&q=80" alt="" class="size-full object-cover" loading="lazy">
                            </div>
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-sm font-bold">Local favorites</p>
                                    <flux:text size="xs" class="mt-0.5">Handpicked near you</flux:text>
                                </div>
                                <span class="text-xs font-semibold text-accent">Explore →</span>
                            </div>
                        </a>

                        <div class="absolute -bottom-3 right-2 z-20 flex items-center gap-3 rounded-2xl border border-zinc-700 bg-zinc-900/95 px-4 py-3 text-white shadow-lg backdrop-blur-md sm:right-4">
                            <span class="grid size-9 place-items-center rounded-xl bg-amber-400/20 text-base font-bold text-amber-300">★</span>
                            <div>
                                <p class="text-[11px] font-medium uppercase tracking-wider text-white/60">Community favorites</p>
                                <p class="text-sm font-bold leading-tight">{{ $shops->count() }} <span class="font-normal text-white/60">local shops</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- CATEGORIES STRIP --}}
        <section id="categories" class="scroll-mt-24 border-y border-zinc-200 py-5 dark:border-zinc-700">
            <div class="no-scrollbar mx-auto flex max-w-7xl items-center gap-3 overflow-x-auto px-4 sm:px-6 lg:px-8">
                <flux:text size="xs" class="mr-1 shrink-0 font-bold uppercase tracking-wider">Popular:</flux:text>
                @foreach($categories as $category)
                    <a href="{{ route('shops.index', ['category' => $category->slug]) }}"
                       class="inline-flex shrink-0 items-center gap-2 rounded-full border border-zinc-200 px-4 py-2 text-sm font-medium transition-all hover:border-accent/40 hover:text-accent dark:border-zinc-700">
                        {{ $category->name }}
                        <flux:text size="xs">{{ $category->shops_count }}</flux:text>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- FEATURED SHOPS --}}
        <section class="py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <flux:text size="xs" class="mb-1.5 font-bold uppercase tracking-widest text-accent">Community picks</flux:text>
                        <flux:heading level="2" size="xl" class="font-editorial tracking-tight">Highly reviewed</flux:heading>
                    </div>
                    <flux:link href="{{ route('shops.index') }}" class="text-sm font-semibold">View all shops →</flux:link>
                </div>

                <div class="grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
                    @php
                        $cardImages = [
                            'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1600334129128-685c5582fd35?auto=format&fit=crop&w=900&q=80',
                            'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=900&q=80',
                        ];
                    @endphp
                    @forelse($shops->take(3) as $index => $shop)
                        <flux:card class="group flex cursor-pointer flex-col overflow-hidden p-0 transition-all duration-300 hover:-translate-y-1">
                            <a href="{{ route('shops.show', $shop) }}" class="relative h-52 overflow-hidden">
                                <img src="{{ $shop->cover_photo ?: ($shop->photos->first()?->url ?: $cardImages[$index % count($cardImages)]) }}" alt="{{ $shop->name }}" class="size-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">
                                <flux:badge size="sm" class="absolute left-3.5 top-3.5 backdrop-blur-md">{{ $shop->category->name }}</flux:badge>
                                <span class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-black/50 to-transparent"></span>
                                <span class="absolute bottom-3 left-3.5 text-xs font-medium text-white/90">{{ $shop->address ?: 'Local favorite' }}</span>
                            </a>
                            <div class="flex flex-1 flex-col justify-between p-6">
                                <div>
                                    <div class="mb-2 flex items-start justify-between gap-2">
                                        <flux:heading size="lg" class="font-bold transition-colors group-hover:text-accent">{{ $shop->name }}</flux:heading>
                                        @if($shop->latestRating)
                                            <flux:badge size="sm">
                                                {{ number_format((float) $shop->latestRating->rating, 1) }}
                                                <span class="text-amber-500">★</span>
                                                <span class="opacity-60">({{ $shop->latestRating->review_count }})</span>
                                            </flux:badge>
                                        @else
                                            <flux:badge size="sm" color="green">Local shop</flux:badge>
                                        @endif
                                    </div>
                                    <flux:text size="sm" class="mb-5 line-clamp-2 leading-relaxed">{{ $shop->description }}</flux:text>
                                </div>
                                <div class="flex items-center justify-between border-t border-zinc-100 pt-3 dark:border-zinc-800">
                                    <flux:text size="sm" class="inline-flex items-center gap-1 font-semibold text-accent transition-transform group-hover:translate-x-1">View shop →</flux:text>
                                    <flux:text size="xs">{{ $shop->address ?: $shop->category->name }}</flux:text>
                                </div>
                            </div>
                        </flux:card>
                    @empty
                        <flux:text>No shops have been added yet. Check back soon.</flux:text>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- WHY GROWABLE --}}
        <section id="why-growable" class="scroll-mt-24 border-t border-zinc-200 bg-zinc-50 py-16 dark:border-zinc-700 dark:bg-zinc-900/50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-12 max-w-2xl">
                    <flux:text size="xs" class="mb-2 font-bold uppercase tracking-widest text-accent">Why Growable</flux:text>
                    <flux:heading level="2" size="xl" class="font-editorial">Built to help neighborhood gems thrive.</flux:heading>
                </div>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3 md:gap-8">
                    <flux:card class="p-6">
                        <div class="font-editorial mb-4 grid size-10 place-items-center rounded-xl bg-zinc-100 text-lg font-bold dark:bg-zinc-800">01</div>
                        <flux:heading size="sm" class="mb-2 font-bold">Curated local discovery</flux:heading>
                        <flux:text size="sm" class="leading-relaxed">Find independent cafes, studios, makers, and neighborhood staples worth getting to know.</flux:text>
                    </flux:card>
                    <flux:card class="p-6">
                        <div class="font-editorial mb-4 grid size-10 place-items-center rounded-xl bg-zinc-100 text-lg font-bold dark:bg-zinc-800">02</div>
                        <flux:heading size="sm" class="mb-2 font-bold">Thoughtful community reviews</flux:heading>
                        <flux:text size="sm" class="leading-relaxed">Discover honest recommendations and share your favorite places with the people around you.</flux:text>
                    </flux:card>
                    <flux:card class="p-6">
                        <div class="font-editorial mb-4 grid size-10 place-items-center rounded-xl bg-zinc-100 text-lg font-bold dark:bg-zinc-800">03</div>
                        <flux:heading size="sm" class="mb-2 font-bold">Direct shop connection</flux:heading>
                        <flux:text size="sm" class="leading-relaxed">Explore shop details and connect directly with small businesses in your neighborhood.</flux:text>
                    </flux:card>
                </div>
            </div>
        </section>

    </main>

    {{-- FOOTER --}}
    <flux:footer>
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <flux:brand href="{{ route('home') }}">
                <span class="grid size-7 place-items-center rounded-full bg-accent text-accent-foreground">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/></svg>
                </span>
                <span class="font-bold">Growable</span>
            </flux:brand>
            <flux:text size="sm">Discover local. Support small.</flux:text>
            <div class="flex gap-5">
                <flux:link href="{{ route('shops.index') }}" size="sm">Explore shops</flux:link>
                @guest
                    <flux:link href="{{ route('register') }}" size="sm">Join Growable</flux:link>
                @endguest
            </div>
        </div>
    </flux:footer>

</body>
</html>