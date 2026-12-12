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
                <span class="grid size-9 place-items-center text-brand">
                    <svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/></svg>
                </span>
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
