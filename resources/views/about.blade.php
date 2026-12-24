<x-layouts::public title="About Growable" nav-active="about">
    <div class="bg-[#f7f8f4] text-[#19312a] dark:bg-brand-dark dark:text-zinc-100">
        <section class="relative overflow-hidden border-b border-zinc-200/80 py-14 dark:border-white/10 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <p class="font-editorial text-lg text-brand">About Growable</p>
                <h1 class="font-editorial mt-2 max-w-4xl text-4xl leading-[1.05] tracking-tight text-zinc-900 dark:text-white sm:text-6xl">
                    Good places grow<br>
                    <span class="italic text-brand">with their community.</span>
                </h1>
                <p class="mt-5 max-w-2xl text-sm leading-6 text-zinc-600 dark:text-zinc-300 sm:text-base sm:leading-7">
                    Growable helps people find neighborhood businesses and gives local shops a simple way to share what they do.
                </p>
                <a href="{{ route('shops.index') }}" class="mt-7 inline-flex min-h-11 items-center justify-center rounded-lg bg-brand px-5 py-3 text-xs font-bold uppercase tracking-wide text-brand-dark transition-colors hover:bg-brand/90">
                    Discover local shops
                </a>
            </div>
        </section>

        <section class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 md:grid-cols-[.8fr_1.2fr] md:gap-14 lg:px-8 lg:py-16">
            <div>
                <p class="font-editorial text-lg text-brand">Why we’re here</p>
                <h2 class="font-editorial mt-2 text-3xl leading-tight text-zinc-900 dark:text-zinc-100 sm:text-4xl">Make local easier to find.</h2>
            </div>
            <div class="space-y-4 text-sm leading-7 text-zinc-600 dark:text-zinc-300">
                <p>
                    Every neighborhood has independent shops, cafes, studios, and services worth knowing. Growable brings their public details into one place so customers can explore and decide where to go.
                </p>
                <p>
                    Shop profiles can share useful information such as an introduction, address, website, photos, services, and products. Visitors can follow a shop’s review link to leave feedback on Google.
                </p>
                <p>
                    We believe supporting local starts with a clear connection: help people discover a business, learn what it offers, and reach it directly.
                </p>
            </div>
        </section>

        <section class="border-y border-zinc-200/80 bg-white py-12 dark:border-white/10 dark:bg-white/[0.03] sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-7 max-w-2xl">
                    <p class="font-editorial text-lg text-brand">A straightforward approach</p>
                    <h2 class="font-editorial mt-1 text-3xl text-zinc-900 dark:text-zinc-100">From discovery to a real visit.</h2>
                </div>
                <div class="grid gap-4 md:grid-cols-3">
                    <article class="rounded-2xl border border-zinc-200 bg-[#f7f8f4] p-5 dark:border-white/15 dark:bg-[#1b2921]">
                        <p class="font-editorial text-xl text-brand">01</p>
                        <h3 class="mt-3 text-sm font-semibold text-zinc-900 dark:text-zinc-100">Explore nearby businesses</h3>
                        <p class="mt-2 text-xs leading-5 text-zinc-600 dark:text-zinc-300">Search the directory by shop name, category, or details to find a place that fits.</p>
                    </article>
                    <article class="rounded-2xl border border-zinc-200 bg-[#f7f8f4] p-5 dark:border-white/15 dark:bg-[#1b2921]">
                        <p class="font-editorial text-xl text-brand">02</p>
                        <h3 class="mt-3 text-sm font-semibold text-zinc-900 dark:text-zinc-100">Get to know each shop</h3>
                        <p class="mt-2 text-xs leading-5 text-zinc-600 dark:text-zinc-300">Check a shop’s profile for its story, products or services, location, and ways to connect.</p>
                    </article>
                    <article class="rounded-2xl border border-zinc-200 bg-[#f7f8f4] p-5 dark:border-white/15 dark:bg-[#1b2921]">
                        <p class="font-editorial text-xl text-brand">03</p>
                        <h3 class="mt-3 text-sm font-semibold text-zinc-900 dark:text-zinc-100">Share your experience</h3>
                        <p class="mt-2 text-xs leading-5 text-zinc-600 dark:text-zinc-300">When available, use the shop’s review link to share feedback on Google.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="mx-auto flex max-w-7xl flex-col gap-5 px-4 py-12 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8 lg:py-16">
            <div>
                <p class="font-editorial text-2xl text-zinc-900 dark:text-zinc-100">Find your next local favorite.</p>
                <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">Browse the shops and businesses listed on Growable.</p>
            </div>
            <a href="{{ route('shops.index') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-lg bg-brand px-5 py-3 text-xs font-bold uppercase tracking-wide text-brand-dark transition-colors hover:bg-brand/90">
                Explore shops
            </a>
        </section>
    </div>
</x-layouts::public>
