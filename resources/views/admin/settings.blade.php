<x-layouts::app :title="__('Admin Settings')">
    <div class="mx-auto max-w-3xl space-y-5">
        <h1 class="text-3xl font-bold">System settings</h1>
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4 rounded-2xl border border-zinc-200 p-5 dark:border-white/10">
            @csrf
            @foreach(['trial_days','qr_grace_days','reminder_upcoming_days','reminder_window_days'] as $key)
                <label class="block text-sm font-medium">{{ str_replace('_', ' ', ucfirst($key)) }}
                    <input name="{{ $key }}" type="number" min="0" value="{{ $settings[$key] }}" class="mt-1 w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-white/15 dark:bg-[#09130f]">
                </label>
            @endforeach
            <label class="block text-sm font-medium">Trial plan
                <select name="trial_plan_id" class="mt-1 w-full rounded-lg border border-zinc-300 px-3 py-2 dark:border-white/15 dark:bg-[#09130f]">
                    <option value="">None</option>
                    @foreach($plans as $plan)<option value="{{ $plan->id }}" @selected((string) $settings['trial_plan_id'] === (string) $plan->id)>{{ $plan->name }}</option>@endforeach
                </select>
            </label>
            <button class="rounded-lg bg-emerald-700 px-4 py-2 font-semibold text-white">Save settings</button>
        </form>
    </div>
</x-layouts::app>
