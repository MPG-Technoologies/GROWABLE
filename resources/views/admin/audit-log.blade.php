<x-layouts::app title="Audit Log">
    <div class="flex flex-col gap-5">
        <h1 class="text-2xl font-bold">Audit Log</h1>

        <form method="GET" class="flex gap-3">
            <select name="action_type" class="rounded-lg border border-zinc-300 px-3 py-2 dark:border-white/15 dark:bg-[#0A120E]" onchange="this.form.submit()">
                <option value="">All actions</option>
                @foreach($actionTypes as $type)
                    <option value="{{ $type }}" @selected(request('action_type') === $type)>{{ ucwords(str_replace('_', ' ', $type)) }}</option>
                @endforeach
            </select>
        </form>

        <div class="overflow-x-auto rounded-2xl border border-zinc-200 dark:border-white/10">
            <table class="w-full text-sm">
                <thead class="bg-zinc-50 text-zinc-500 dark:bg-[#09130f]">
                    <tr>
                        <th class="px-4 py-3 text-left">When</th>
                        <th class="px-4 py-3 text-left">Admin</th>
                        <th class="px-4 py-3 text-left">Action</th>
                        <th class="px-4 py-3 text-left">Target</th>
                        <th class="px-4 py-3 text-left">Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($actions as $action)
                        <tr class="border-t border-zinc-200 dark:border-white/10">
                            <td class="px-4 py-3 text-zinc-500">{{ $action->created_at?->toDayDateTimeString() }}</td>
                            <td class="px-4 py-3">{{ $action->actor?->name ?? 'Unknown' }}</td>
                            <td class="px-4 py-3">{{ ucwords(str_replace('_', ' ', $action->action_type)) }}</td>
                            <td class="px-4 py-3">{{ $action->target_type ? "{$action->target_type} #{$action->target_id}" : '—' }}</td>
                            <td class="px-4 py-3 text-zinc-500">
                                {{ $action->notes ?: '—' }}
                                @if($action->metadata)
                                    <details class="mt-1"><summary class="cursor-pointer text-xs text-emerald-500">Details</summary>
                                        <pre class="mt-1 text-xs">{{ json_encode($action->metadata, JSON_PRETTY_PRINT) }}</pre>
                                    </details>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-zinc-500">No admin actions logged yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $actions->links() }}
    </div>
</x-layouts::app>
