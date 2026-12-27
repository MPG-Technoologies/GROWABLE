@php
$detailed = $detailed ?? false;
@endphp

@if($subscription)
    @php
        $isExpired = $subscriptionEnd ? $subscriptionEnd->isPast() : false;
        $isEndingSoon = ! $isExpired && $subscriptionEnd && $subscriptionEnd->lte(now()->addDays(7));
        $statusStyles = $isExpired
            ? 'border-red-500/40 bg-red-500/10'
            : ($isEndingSoon ? 'border-amber-500/40 bg-amber-500/10' : 'border-emerald-500/30 bg-emerald-500/10');
        $accentStyles = $isExpired
            ? 'border-red-500/40 bg-white/70 dark:bg-[#09130f]/70'
            : ($isEndingSoon ? 'border-amber-500/40 bg-white/70 dark:bg-[#09130f]/70' : 'border-emerald-500/30 bg-white/70 dark:bg-[#09130f]/70');
        $textStyles = $isExpired
            ? 'text-red-500'
            : ($isEndingSoon ? 'text-amber-500' : 'text-emerald-500');
    @endphp
    <section id="subscription-summary-panel" class="rounded-2xl border p-5 {{ $statusStyles }}">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p id="subscription-status-label" data-status="{{ $isExpired ? 'expired' : ($isEndingSoon ? 'ending-soon' : 'active') }}" class="text-xs font-semibold uppercase tracking-[0.18em] {{ $textStyles }}">
                    {{ $isExpired ? 'Subscription ended' : ($isEndingSoon ? 'Subscription ending soon' : 'Current subscription') }}
                </p>
                <h2 class="mt-1 {{ $detailed ? 'text-2xl' : 'text-xl' }} font-bold">{{ $subscriptionLabel }}</h2>
                <dl class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-zinc-500">Started</dt>
                        <dd class="mt-0.5 font-semibold">{{ $subscription->created_at ? $subscription->created_at->copy()->timezone('UTC')->format('M j, Y g:i A').' UTC' : 'Not available' }}</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">{{ $subscriptionEnd?->isFuture() ? 'Ends' : 'Ended' }}</dt>
                        <dd class="mt-0.5 font-semibold">{{ $subscriptionEnd ? $subscriptionEnd->copy()->timezone('UTC')->format('M j, Y g:i A').' UTC' : 'No end date set' }}</dd>
                    </div>
                </dl>
                @if($detailed)
                    <a href="{{ route('dashboard.shops.billing', $shop) }}" class="mt-3 inline-block text-sm font-semibold {{ $textStyles }}">Manage subscription</a>
                @endif
            </div>
            @if($countdownEnd)
                <div id="subscription-countdown" data-end="{{ $countdownEnd }}" class="grid grid-cols-4 gap-2 text-center">
                    @foreach(['Days' => 'days', 'Hours' => 'hours', 'Minutes' => 'minutes', 'Seconds' => 'seconds'] as $label => $key)
                        <div class="subscription-countdown-cell min-w-16 rounded-xl border px-3 py-2 {{ $accentStyles }}">
                            <div id="countdown-{{ $key }}" class="text-xl font-bold">0</div>
                            <div class="text-[10px] uppercase text-zinc-500">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@else
    <section class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-500">Subscription</p>
        <h2 class="mt-1 text-xl font-bold">No active plan or trial</h2>
        <p class="mt-1 text-sm text-zinc-500">Start a trial or choose a plan to publish this shop.</p>
    </section>
@endif
