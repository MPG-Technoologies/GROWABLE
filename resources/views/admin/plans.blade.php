<x-layouts::app :title="__('Admin Plans')">
    @php($input = 'rounded-lg border border-zinc-300 px-3 py-2 dark:border-white/15 dark:bg-[#09130f]')

    <div class="space-y-6">
        <h1 class="text-3xl font-bold">Plans</h1>

        @if(session('status'))
            <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm">{{ session('status') }}</div>
        @endif

        <div class="grid gap-4 lg:grid-cols-2">
            @foreach($plans as $plan)
                <details class="rounded-2xl border border-zinc-200 bg-white dark:border-white/10 dark:bg-[#0E241B]">
                    <summary class="cursor-pointer list-none p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="font-semibold">{{ $plan->name }}</div>
                                <div class="mt-1 text-sm text-zinc-500">
                                    ₱{{ number_format($plan->monthly_price_centavos / 100, 2) }}/month
                                    · {{ $plan->yearly_discount_percent }}% yearly discount
                                </div>
                            </div>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $plan->is_active ? 'bg-emerald-500/15 text-emerald-500' : 'bg-zinc-500/15 text-zinc-500' }}">
                                {{ $plan->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <div class="mt-3 text-xs text-zinc-500">{{ implode(', ', $plan->features ?: []) ?: 'No features' }}</div>
                    </summary>

                    <form method="POST" action="{{ route('admin.plans.update', $plan) }}" class="grid gap-3 border-t border-zinc-200 p-5 md:grid-cols-2 dark:border-white/10">
                        @csrf
                        @method('PUT')
                        <label class="text-sm font-medium">Plan name
                            <input name="name" required value="{{ $plan->name }}" class="{{ $input }} mt-1 block w-full">
                        </label>
                        <label class="text-sm font-medium">Monthly price (centavos)
                            <input name="monthly_price_centavos" required type="number" min="0" value="{{ $plan->monthly_price_centavos }}" class="{{ $input }} mt-1 block w-full">
                        </label>
                        <label class="text-sm font-medium">Yearly discount (%)
                            <input name="yearly_discount_percent" required type="number" min="0" max="100" value="{{ $plan->yearly_discount_percent }}" class="{{ $input }} mt-1 block w-full">
                        </label>
                        <label class="flex items-center gap-2 text-sm font-medium md:self-end">
                            <input type="checkbox" name="is_active" value="1" @checked($plan->is_active)> Active
                        </label>
                        <fieldset class="md:col-span-2">
                            <legend class="mb-2 text-sm font-medium">Features</legend>
                            <div class="flex flex-wrap gap-4">
                                @foreach($features as $feature)
                                    <label class="flex items-center gap-2 text-sm">
                                        <input type="checkbox" name="features[]" value="{{ $feature->value }}" @checked(in_array($feature->value, $plan->features ?: [], true))>
                                        {{ $feature->value }}
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                        <button class="rounded-lg bg-emerald-700 px-4 py-2 font-semibold text-white md:col-span-2">Save changes</button>
                    </form>
                </details>
            @endforeach
        </div>

        <form method="POST" action="{{ route('admin.plans.store') }}" class="grid gap-3 rounded-2xl border border-zinc-200 p-5 md:grid-cols-2 dark:border-white/10">
            @csrf
            <h2 class="text-xl font-bold md:col-span-2">Create plan</h2>
            <input name="name" required placeholder="Plan name" class="{{ $input }}">
            <input name="monthly_price_centavos" required type="number" min="0" placeholder="Monthly price in centavos" class="{{ $input }}">
            <input name="yearly_discount_percent" required type="number" min="0" max="100" value="0" class="{{ $input }}">
            <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" checked> Active</label>
            <fieldset class="md:col-span-2">
                <legend class="mb-2 text-sm font-medium">Features</legend>
                <div class="flex flex-wrap gap-4">
                    @foreach($features as $feature)
                        <label class="flex items-center gap-2"><input type="checkbox" name="features[]" value="{{ $feature->value }}"> {{ $feature->value }}</label>
                    @endforeach
                </div>
            </fieldset>
            <button class="rounded-lg bg-emerald-700 px-4 py-2 font-semibold text-white md:col-span-2">Create plan</button>
        </form>
    </div>
</x-layouts::app>
