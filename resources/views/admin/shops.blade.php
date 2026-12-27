<x-layouts::app :title="__('Admin Shops')">
    <h1 class="text-3xl font-bold">Shops</h1>
    <div class="mt-5 space-y-3">
        @foreach($shops as $shop)
            <div class="rounded-xl border border-zinc-200 p-4 dark:border-white/10">
                <div class="font-semibold">{{ $shop->name }}</div>
                <div class="text-sm text-zinc-500">Owner: {{ $shop->owner->email }} · Status: {{ $shop->status }} · Subscription: {{ $shop->subscription?->isActive() ? 'Active' : 'Inactive' }}</div>
                <form method="POST" action="{{ route('admin.shops.status', $shop) }}" class="mt-3 flex items-center gap-2">
                    @csrf
                    <select name="status" class="rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:border-white/15 dark:bg-[#09130f]">
                        @foreach(['draft' => 'Draft', 'active' => 'Active', 'suspended' => 'Suspended'] as $value => $label)
                            <option value="{{ $value }}" @selected($shop->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-lg bg-emerald-700 px-3 py-2 text-sm font-semibold text-white">Apply</button>
                </form>
            </div>
        @endforeach
        {{ $shops->links() }}
    </div>
</x-layouts::app>
