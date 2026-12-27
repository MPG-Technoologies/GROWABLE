<x-layouts::app :title="__('Billing')">
    <div class="mx-auto w-full max-w-4xl space-y-6">
        <div>
            <h1 class="text-3xl font-bold">Billing for {{ $shop->name }}</h1>
            <p class="mt-1 text-sm text-zinc-500">Manage the subscription for this shop.</p>
        </div>

        @if(session('status'))
            <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm">{{ session('status') }}</div>
        @endif

        @php($subscription = $shop->subscription)
        <section class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
            <h2 class="text-xl font-bold">Current status</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-3">
                <div><dt class="text-sm text-zinc-500">Status</dt><dd class="mt-1 font-semibold">{{ $subscription?->isActive() ? 'Active' : ($shop->status === 'suspended' ? 'Suspended' : 'Expired') }}</dd></div>
                <div><dt class="text-sm text-zinc-500">Ends at</dt><dd class="mt-1 font-semibold">{{ $subscription?->endsAt()?->toDayDateTimeString() ?? 'No subscription' }}</dd></div>
                <div><dt class="text-sm text-zinc-500">QR grace</dt><dd class="mt-1 font-semibold">{{ $subscription ? ($subscription->qrWorks() ? 'Available' : 'Ended') : 'N/A' }}</dd></div>
            </dl>
        </section>

        <section class="space-y-4">
            <h2 class="text-xl font-bold">Choose a plan</h2>
            @foreach($plans as $plan)
                <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h3 class="font-bold">{{ $plan->name }}</h3>
                            <p class="text-sm text-zinc-500">₱{{ number_format($plan->monthly_price_centavos / 100, 2) }} / month</p>
                            @if($plan->yearly_discount_percent)
                                <p class="text-sm text-emerald-500">{{ $plan->yearly_discount_percent }}% yearly discount</p>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('dashboard.shops.billing.extend', $shop) }}" class="flex gap-2">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <select name="months" class="rounded-lg border border-zinc-300 px-3 py-2 dark:border-white/15 dark:bg-[#09130f]">
                                <option value="1">1 month</option>
                                <option value="12">12 months</option>
                            </select>
                            <button class="rounded-lg bg-emerald-700 px-4 py-2 font-semibold text-white">Extend</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </section>
    </div>
</x-layouts::app>
