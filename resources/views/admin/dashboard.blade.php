<x-layouts::app :title="__('Admin Dashboard')">
    <div class="space-y-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-amber-500">Administration</p>
            <h1 class="mt-1 text-3xl font-bold">Admin Dashboard</h1>
            <p class="mt-1 text-sm text-zinc-500">Platform, billing, and subscription overview.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach([
                'shops' => ['All shops', 'building-storefront'],
                'active_subscriptions' => ['Active subscriptions', 'bolt'],
                'subscriptions' => ['Subscription rows', 'credit-card'],
                'plans' => ['Plans', 'rectangle-stack'],
                'pending_payments' => ['Pending payments', 'clock'],
                'paid_payments' => ['Paid payments', 'check-circle'],
            ] as $key => [$label, $icon])
                <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-zinc-500">{{ $label }}</p>
                        <flux:icon :icon="$icon" class="size-5 text-amber-500" />
                    </div>
                    <p class="mt-3 text-4xl font-bold">{{ $counts[$key] }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
            <section class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold">Recent payments</h2>
                    <a href="{{ route('admin.payments') }}" class="text-sm text-emerald-500">View all</a>
                </div>
                <div class="mt-4 space-y-3">
                    @forelse($recentPayments as $payment)
                        <div class="flex items-center justify-between rounded-xl border border-zinc-200 p-4 dark:border-white/10">
                            <div>
                                <p class="font-semibold">{{ $payment->shop?->name ?? 'Unknown shop' }}</p>
                                <p class="mt-1 text-xs text-zinc-500">{{ $payment->plan?->name ?? 'Plan' }} · {{ $payment->gateway_ref }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold">₱{{ number_format($payment->amount_centavos / 100, 2) }}</p>
                                <p class="mt-1 text-xs capitalize text-zinc-500">{{ $payment->status }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="rounded-xl bg-zinc-50 p-5 text-sm text-zinc-500 dark:bg-[#09130f]">No payments yet.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-5">
                <h2 class="text-lg font-bold">Quick admin</h2>
                <div class="mt-4 space-y-2">
                    <a href="{{ route('admin.settings') }}" class="block rounded-lg border border-amber-500/30 bg-white/70 px-3 py-2 text-sm dark:bg-[#0E241B]/70">System Settings</a>
                    <a href="{{ route('admin.plans') }}" class="block rounded-lg border border-amber-500/30 bg-white/70 px-3 py-2 text-sm dark:bg-[#0E241B]/70">Manage Plans</a>
                    <a href="{{ route('admin.subscriptions') }}" class="block rounded-lg border border-amber-500/30 bg-white/70 px-3 py-2 text-sm dark:bg-[#0E241B]/70">Subscriptions</a>
                </div>
            </section>
        </div>
    </div>
</x-layouts::app>
