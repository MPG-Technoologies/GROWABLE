<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        @if(session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif

        <div>
            <p class="text-sm text-zinc-500">Welcome back, {{ auth()->user()->name }}</p>
            <h1 class="mt-1 text-3xl font-bold">Your overview</h1>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]"><p class="text-sm text-zinc-500">My shops</p><p class="mt-2 text-4xl font-bold">{{ $stats['shops'] }}</p></div>
            <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]"><p class="text-sm text-zinc-500">Profile views</p><p class="mt-2 text-4xl font-bold">{{ $stats['views'] }}</p></div>
            <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-white/10 dark:bg-[#0E241B]"><p class="text-sm text-zinc-500">Google redirects</p><p class="mt-2 text-4xl font-bold">{{ $stats['redirects'] }}</p></div>
        </div>
    </div>
</x-layouts::app>
