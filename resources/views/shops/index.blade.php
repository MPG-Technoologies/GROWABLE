<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Explore Shops — Growable</title>@vite(['resources/css/app.css','resources/js/app.js'])@fluxAppearance</head>
<body data-theme-page class="bg-[#f7f8f4] text-[#19312a]">
<header class="border-b border-[#19312a]/10 bg-white">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
        <a href="/" class="flex items-center gap-2 text-xl font-bold"><span class="grid size-9 place-items-center rounded-full bg-[#1d5a46] text-white">G</span>Growable</a>
        <div class="flex items-center gap-3"><a href="/" class="text-sm font-bold">Back home</a>@include('partials.theme-toggle')</div>
    </nav>
</header>
<main class="mx-auto max-w-7xl px-6 py-12">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div><p class="text-xs font-bold uppercase tracking-[0.2em] text-[#d47c46]">Explore</p><h1 class="mt-2 text-5xl font-bold tracking-tight">Find a local favorite</h1></div>
        <form class="flex w-full max-w-md rounded-full bg-white p-2 shadow-sm">
            <input name="search" value="{{ request('search') }}" placeholder="Search shops" class="min-w-0 flex-1 border-0 bg-transparent px-4 outline-none">
            @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
            <button class="rounded-full bg-[#19312a] px-5 py-2.5 text-sm font-bold text-white">Search</button>
        </form>
    </div>
    <div class="mt-8 flex gap-2 overflow-x-auto pb-2">
        <a href="{{ route('shops.index', ['search' => request('search')]) }}" class="shrink-0 rounded-full px-4 py-2 text-sm {{ !request('category') ? 'bg-[#19312a] text-white' : 'border border-[#19312a]/15' }}">All</a>
        @foreach($categories as $category)
            <a href="{{ route('shops.index', ['category' => $category->slug, 'search' => request('search')]) }}" class="shrink-0 rounded-full px-4 py-2 text-sm {{ request('category') === $category->slug ? 'bg-[#19312a] text-white' : 'border border-[#19312a]/15' }}">{{ $category->name }}</a>
        @endforeach
    </div>
    <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach($shops as $shop)
            <article class="overflow-hidden rounded-[1.75rem] border border-[#19312a]/10 bg-white">
                <div class="h-44 bg-[linear-gradient(135deg,#dce8cd,#9db99e)] p-5"><span class="rounded-full bg-white/90 px-3 py-1.5 text-xs font-bold">{{ $shop->category->name }}</span></div>
                <div class="p-5"><div class="flex justify-between gap-3"><h2 class="text-xl font-bold">{{ $shop->name }}</h2><span class="font-bold">{{ number_format((float) ($shop->latestRating?->rating ?? 4.8), 1) }} ★</span></div><p class="mt-2 line-clamp-2 text-sm text-[#66766f]">{{ $shop->description }}</p><a href="{{ route('shops.show', $shop) }}" class="mt-5 inline-block text-sm font-bold text-[#2e7560]">View shop →</a></div>
            </article>
        @endforeach
    </div>
    <div class="mt-10">{{ $shops->links() }}</div>
</main>
</body>
</html>
