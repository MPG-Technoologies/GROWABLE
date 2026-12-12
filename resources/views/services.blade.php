<x-layouts::public title="Services" nav-active="services">
    <div class="bg-[#f7f8f4] text-[#19312a] dark:bg-brand-dark dark:text-zinc-100">
        <section class="border-b border-zinc-200/80 py-14 dark:border-white/10 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <p class="font-editorial text-lg text-brand">Services</p>
                <h1 class="font-editorial mt-2 max-w-4xl text-4xl leading-[1.05] tracking-tight text-zinc-900 dark:text-white sm:text-6xl">
                    A clearer path from<br>
                    <span class="italic text-brand">local discovery to connection.</span>
                </h1>
                <p class="mt-5 max-w-2xl text-sm leading-6 text-zinc-600 dark:text-zinc-300 sm:text-base sm:leading-7">
                    Growable brings neighborhood businesses and the people looking for them together with searchable listings, useful shop profiles, and tracked review links.
                </p>
                <a href="{{ route('shops.index') }}" class="mt-7 inline-flex min-h-11 items-center justify-center rounded-lg bg-brand px-5 py-3 text-xs font-bold uppercase tracking-wide text-brand-dark transition-colors hover:bg-brand/90">
                    Browse the directory
                </a>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <div class="mb-7 max-w-2xl">
                <p class="font-editorial text-lg text-brand">What Growable offers</p>
                <h2 class="font-editorial mt-1 text-3xl text-zinc-900 dark:text-zinc-100">Useful tools for local discovery.</h2>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <article class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/15 dark:bg-[#1b2921] sm:p-6">
                    <span class="grid size-10 place-items-center rounded-full bg-brand/10 text-brand" aria-hidden="true">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    </span>
                    <h3 class="mt-4 text-sm font-semibold text-zinc-900 dark:text-zinc-100">Searchable shop directory</h3>
                    <p class="mt-2 text-xs leading-5 text-zinc-600 dark:text-zinc-300">Customers can browse active shops and search by name, category, description, or address.</p>
                </article>
                <article class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/15 dark:bg-[#1b2921] sm:p-6">
                    <span class="grid size-10 place-items-center rounded-full bg-brand/10 text-brand" aria-hidden="true">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/><path d="M4 5.5v16M8 7h8m-8 4h8"/></svg>
                    </span>
                    <h3 class="mt-4 text-sm font-semibold text-zinc-900 dark:text-zinc-100">Public shop profiles</h3>
                    <p class="mt-2 text-xs leading-5 text-zinc-600 dark:text-zinc-300">Profiles bring a shop’s details, photos, location, website, products, and services together.</p>
                </article>
                <article class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/15 dark:bg-[#1b2921] sm:p-6">
                    <span class="grid size-10 place-items-center rounded-full bg-brand/10 text-brand" aria-hidden="true">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.07 0l3-3A5 5 0 0 0 13 2.93l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.07 0l-3 3A5 5 0 0 0 11 21.07l1.71-1.71"/></svg>
                    </span>
                    <h3 class="mt-4 text-sm font-semibold text-zinc-900 dark:text-zinc-100">Tracked review links</h3>
                    <p class="mt-2 text-xs leading-5 text-zinc-600 dark:text-zinc-300">A shop’s review link records visits and redirects before sending customers to its Google review destination.</p>
                </article>
                <article class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/15 dark:bg-[#1b2921] sm:p-6">
                    <span class="grid size-10 place-items-center rounded-full bg-brand/10 text-brand" aria-hidden="true">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h17"/><path d="m7 15 4-4 3 2 5-6"/></svg>
                    </span>
                    <h3 class="mt-4 text-sm font-semibold text-zinc-900 dark:text-zinc-100">Shop activity overview</h3>
                    <p class="mt-2 text-xs leading-5 text-zinc-600 dark:text-zinc-300">Shop owners can review profile visits and Google redirects from their dashboard.</p>
                </article>
                <article class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/15 dark:bg-[#1b2921] sm:p-6">
                    <span class="grid size-10 place-items-center rounded-full bg-brand/10 text-brand" aria-hidden="true">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 3 8l9 5 9-5-9-5Z"/><path d="m3 12 9 5 9-5m-18 4 9 5 9-5"/></svg>
                    </span>
                    <h3 class="mt-4 text-sm font-semibold text-zinc-900 dark:text-zinc-100">Products and services</h3>
                    <p class="mt-2 text-xs leading-5 text-zinc-600 dark:text-zinc-300">Shop pages can show offerings with descriptions and prices, helping visitors understand what’s available.</p>
                </article>
                <article class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/15 dark:bg-[#1b2921] sm:p-6">
                    <span class="grid size-10 place-items-center rounded-full bg-brand/10 text-brand" aria-hidden="true">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    </span>
                    <h3 class="mt-4 text-sm font-semibold text-zinc-900 dark:text-zinc-100">Direct ways to connect</h3>
                    <p class="mt-2 text-xs leading-5 text-zinc-600 dark:text-zinc-300">Public profiles give customers a clear route to a shop’s website, map, or Google review page.</p>
                </article>
            </div>
        </section>

        <section class="border-t border-zinc-200/80 bg-white py-12 dark:border-white/10 dark:bg-white/[0.03] sm:py-16">
            <div class="mx-auto flex max-w-7xl flex-col gap-5 px-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
                <div>
                    <p class="font-editorial text-2xl text-zinc-900 dark:text-zinc-100">Ready to explore local?</p>
                    <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">Find a shop and see what your neighborhood has to offer.</p>
                </div>
                <a href="{{ route('shops.index') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-lg bg-brand px-5 py-3 text-xs font-bold uppercase tracking-wide text-brand-dark transition-colors hover:bg-brand/90">
                    Discover shops
                </a>
            </div>
        </section>
    </div>
</x-layouts::public>
