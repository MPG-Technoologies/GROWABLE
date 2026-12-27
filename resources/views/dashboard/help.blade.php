<x-layouts::app :title="__('Help & Support')">
    <div class="mx-auto w-full max-w-4xl space-y-5">
        <div>
            <h1 class="text-3xl font-bold">Help & Support</h1>
            <p class="mt-1 text-sm text-zinc-500">Find quick answers or contact our team.</p>
        </div>

        <section class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
            <h2 class="text-xl font-bold">Frequently asked questions</h2>
            <div class="mt-4 space-y-4 text-sm">
                <div><p class="font-semibold">How do I publish a shop?</p><p class="mt-1 text-zinc-500">Open the shop, complete its page setup, then use Publish or change it to active in shop settings.</p></div>
                <div><p class="font-semibold">How does a trial work?</p><p class="mt-1 text-zinc-500">A trial is granted when a shop is first published, subject to the trial already used by the account.</p></div>
                <div><p class="font-semibold">Where do I manage billing?</p><p class="mt-1 text-zinc-500">Use Billing & Pricing to see all shops and manage a specific subscription.</p></div>
            </div>
        </section>

        <section class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
            <h2 class="text-xl font-bold">Contact support</h2>
            <p class="mt-2 text-sm text-zinc-500">Email <a class="text-emerald-500" href="mailto:support@reviewboost.app">support@reviewboost.app</a> and include the shop name and a description of the issue.</p>
        </section>
    </div>
</x-layouts::app>
