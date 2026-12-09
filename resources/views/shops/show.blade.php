<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $shop->name }} — Growable</title>@vite(['resources/css/app.css','resources/js/app.js'])@fluxAppearance</head>
<body data-theme-page class="bg-[#f7f8f4] text-[#19312a]">
<header class="border-b border-[#19312a]/10 bg-white"><nav class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5"><a href="/" class="flex items-center gap-2 text-xl font-bold"><span class="grid size-9 place-items-center rounded-full bg-[#1d5a46] text-white">G</span>Growable</a><div class="flex items-center gap-3"><a href="{{ route('shops.index') }}" class="text-sm font-bold">← Explore</a>@include('partials.theme-toggle')</div></nav></header>
<main>
    <div class="h-72 bg-[linear-gradient(135deg,#bdd2ae,#6f987c)] md:h-[390px]"></div>
    <div class="mx-auto max-w-6xl px-6">
        <div class="-mt-16 rounded-[2rem] bg-white p-6 shadow-[0_18px_50px_rgba(25,49,42,.10)] md:p-10">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div><p class="text-sm font-bold text-[#2e7560]">{{ $shop->category->name }}</p><h1 class="mt-2 text-4xl font-bold md:text-5xl">{{ $shop->name }}</h1><p class="mt-3 text-[#66766f]">{{ $shop->address }}</p></div>
                <div class="flex items-center gap-3"><div class="text-right"><p class="text-2xl font-bold">{{ number_format((float) ($shop->latestRating?->rating ?? 4.8), 1) }} ★</p><p class="text-xs text-[#66766f]">{{ $shop->latestRating?->review_count ?? 0 }} reviews</p></div>
                    @if($shop->google_review_url)<a href="{{ route('review.redirect', ['token' => $shop->qr_token, 'source' => 'direct']) }}" class="rounded-full bg-[#ed9360] px-5 py-3 font-bold">Add a review</a>@else<a href="{{ route('review.redirect', ['token' => $shop->qr_token, 'source' => 'direct']) }}" class="rounded-full bg-[#ed9360] px-5 py-3 font-bold">Leave a review</a>@endif
                </div>
            </div>
        </div>
        <div class="grid gap-10 py-12 md:grid-cols-[1fr_320px]">
            <section><h2 class="text-2xl font-bold">About</h2><p class="mt-4 leading-8 text-[#56685f]">{{ $shop->about ?: $shop->description }}</p>
                @if($shop->items->isNotEmpty())<h2 class="mt-10 text-2xl font-bold">Services & products</h2><div class="mt-5 grid gap-3 sm:grid-cols-2">@foreach($shop->items as $item)<article class="rounded-2xl border border-[#19312a]/10 bg-white p-5"><div class="flex justify-between gap-3"><h3 class="font-bold">{{ $item->name }}</h3><span class="text-sm font-bold">{{ $item->price_label ?: ($item->price ? '₱'.number_format((float) $item->price, 2) : '') }}</span></div><p class="mt-2 text-sm text-[#66766f]">{{ $item->description }}</p></article>@endforeach</div>@endif
            </section>
            <aside class="rounded-[1.5rem] bg-[#19312a] p-6 text-white"><h2 class="text-xl font-bold">Visit</h2><dl class="mt-5 space-y-4 text-sm"><div><dt class="text-white/60">Address</dt><dd class="mt-1">{{ $shop->address ?: 'Address not provided' }}</dd></div>@if($shop->website_url)<div><dt class="text-white/60">Website</dt><dd class="mt-1"><a href="{{ $shop->website_url }}" target="_blank" class="underline">Visit website</a></dd></div>@endif</dl></aside>
        </div>
    </div>
</main>
</body>
</html>
