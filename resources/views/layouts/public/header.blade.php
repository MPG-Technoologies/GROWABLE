@php
    $navActive = $navActive ?? null;
    $aboutUrl = route('about');
    $servicesUrl = route('services');
    $discoverUrl = route('shops.index');
@endphp

<flux:header sticky class="border-b border-zinc-200/80 bg-white/90 backdrop-blur-md dark:border-white/10 dark:bg-brand-dark/90">
    <flux:navbar class="mx-auto w-full max-w-7xl px-2 sm:px-4 lg:pl-4 lg:pr-2">
        <div class="mx-auto flex w-full items-center justify-between">
            <flux:brand href="{{ route('home') }}" aria-label="Growable home">
                <img src="{{ asset('growable-no-background.svg') }}" alt="" class="size-9 object-contain">
                <span class="text-lg font-bold tracking-tight sm:text-xl">Growable</span>
            </flux:brand>

            <div class="flex items-center gap-4 sm:gap-6">
                <nav class="hidden items-center gap-4 sm:flex sm:gap-6 lg:gap-8" aria-label="Public navigation">
                    <a href="{{ $aboutUrl }}" @class(['text-[9px] font-medium uppercase tracking-wide transition-colors hover:text-brand', 'text-brand' => $navActive === 'about', 'text-zinc-700 dark:text-zinc-200' => $navActive !== 'about']) @if($navActive === 'about') aria-current="page" @endif>About</a>
                    <a href="{{ $servicesUrl }}" @class(['text-[9px] font-medium uppercase tracking-wide transition-colors hover:text-brand', 'text-brand' => $navActive === 'services', 'text-zinc-700 dark:text-zinc-200' => $navActive !== 'services']) @if($navActive === 'services') aria-current="page" @endif>Services</a>
                    <a href="{{ $discoverUrl }}" class="text-[9px] font-medium uppercase tracking-wide text-zinc-700 transition-colors hover:text-brand dark:text-zinc-200">Discover</a>
                </nav>
                @include('partials.theme-toggle')
            </div>
        </div>
    </flux:navbar>
</flux:header>
