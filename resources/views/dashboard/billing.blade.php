<x-layouts::app :title="__('Billing & Pricing')">
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-bold">Billing & Pricing</h1>
            <p class="mt-1 text-sm text-zinc-500">Manage subscriptions across every shop you own.</p>
        </div>

        <section class="space-y-3">
            @forelse($shops as $shop)
                @php($subscription = $shop->subscription)
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
                    <div>
                        <p class="font-bold">{{ $shop->name }}</p>
                        <p class="mt-1 text-sm text-zinc-500">{{ $subscription?->isActive() ? 'Active' : 'Inactive' }} · {{ $subscription?->endsAt()?->diffForHumans(now(), ['parts' => 2]) ?? 'No subscription' }}</p>
                    </div>
                    <a href="{{ route('dashboard.shops.billing', $shop) }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white">Manage</a>
                </div>
            @empty
                <div class="rounded-2xl border border-zinc-200 p-8 text-center text-sm text-zinc-500 dark:border-white/10">No shops yet.</div>
            @endforelse
        </section>

        <section class="space-y-4">
            <h2 class="text-2xl font-bold">Plans & Pricing</h2>
            <div class="grid gap-4 lg:grid-cols-3">
                @foreach($plans as $plan)
                    <article class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
                        <h3 class="text-xl font-bold">{{ $plan->name }}</h3>
                        <p class="mt-2 text-2xl font-bold">₱{{ number_format($plan->monthly_price_centavos / 100, 2) }}<span class="text-sm font-normal text-zinc-500"> / month</span></p>
                        @if($plan->yearly_discount_percent)
                            <p class="mt-1 text-sm text-emerald-500">{{ $plan->yearly_discount_percent }}% yearly discount</p>
                        @endif
                        @if($shops->isNotEmpty())
                            <form method="POST" class="mt-5 account-plan-form space-y-2" data-plan-id="{{ $plan->id }}">
                                @csrf
                                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                <select name="shop_id" required class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-white/15 dark:bg-[#09130f]">
                                    @foreach($shops as $shop)<option value="{{ $shop->id }}">{{ $shop->name }}</option>@endforeach
                                </select>
                                <select name="months" class="w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-white/15 dark:bg-[#09130f]">
                                    <option value="1">1 month</option>
                                    <option value="12">12 months</option>
                                </select>
                                <button class="w-full rounded-lg bg-emerald-700 px-4 py-2 font-semibold text-white">Choose plan</button>
                            </form>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    </div>

    <script>
        document.querySelectorAll('.account-plan-form').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                const shopId = form.elements.shop_id.value;
                form.action = `/dashboard/shops/${shopId}/billing/extend`;
                form.submit();
            });
        });
    </script>
</x-layouts::app>
