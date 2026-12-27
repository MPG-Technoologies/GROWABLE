<x-layouts::app :title="__('Inbox')">
    <div class="mx-auto w-full max-w-4xl space-y-5">
        <div>
            <h1 class="text-3xl font-bold">Inbox</h1>
            <p class="mt-1 text-sm text-zinc-500">Updates about your shops and account.</p>
        </div>

        <div class="space-y-3">
            @forelse($notifications as $notification)
                <a href="{{ route('dashboard.inbox.open', $notification) }}" class="flex items-start gap-3 rounded-2xl border border-zinc-200 bg-white p-4 dark:border-white/10 dark:bg-[#0E241B]">
                    <span class="mt-1 size-2.5 shrink-0 rounded-full {{ $notification->is_read ? 'bg-zinc-300 dark:bg-zinc-600' : 'bg-emerald-500' }}"></span>
                    <div class="min-w-0">
                        <p class="font-semibold">{{ $notification->title }}</p>
                        <p class="mt-1 text-sm text-zinc-500">{{ $notification->message }}</p>
                        <p class="mt-2 text-xs text-zinc-400">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                </a>
            @empty
                <div class="rounded-2xl border border-zinc-200 p-8 text-center text-sm text-zinc-500 dark:border-white/10">No notifications yet.</div>
            @endforelse
        </div>
    </div>
</x-layouts::app>
