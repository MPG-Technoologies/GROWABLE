<x-layouts::app :title="__('Admin Subscriptions')">
    <h1 class="text-3xl font-bold">Subscriptions</h1>
    <div class="mt-5 space-y-3">
        @foreach($subscriptions as $subscription)
            @php($shop = $subscription->shop)
            <div class="rounded-xl border border-zinc-200 p-5 dark:border-white/10">
                <p class="font-bold">{{ $shop->name }} — {{ $subscription->plan?->name ?? 'Trial' }}</p>
                <p class="text-sm text-zinc-500">Owner: {{ $shop->owner->email }} · Ends: {{ $subscription->endsAt()?->toDayDateTimeString() ?? '—' }}</p>

                <form method="POST" action="{{ route('admin.shops.subscription', $shop) }}" class="mt-4 flex flex-wrap items-end gap-3">
                    @csrf
                    <label class="text-sm">Plan
                        <select name="plan_id" class="mt-1 block rounded-lg border border-zinc-300 px-3 py-2 dark:border-white/15 dark:bg-[#0A120E]">
                            <option value="">Keep current</option>
                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm">Days (max 7)
                        <input type="number" name="days" value="7" min="1" max="7" required class="mt-1 block w-20 rounded-lg border border-zinc-300 px-3 py-2 dark:border-white/15 dark:bg-[#0A120E]">
                    </label>
                    <label class="min-w-[200px] flex-1 text-sm">Comment (optional)
                        <input name="comment" maxlength="255" placeholder="e.g. testing, support follow-up" class="mt-1 block w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-white/15 dark:bg-[#0A120E]">
                    </label>
                    <button class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white">Grant</button>
                </form>
            </div>
        @endforeach
        {{ $subscriptions->links() }}
    </div>
</x-layouts::app>
