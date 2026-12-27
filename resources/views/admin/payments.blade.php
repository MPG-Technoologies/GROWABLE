<x-layouts::app :title="__('Admin Payments')">
    <h1 class="text-3xl font-bold">Payments</h1>
    <div class="mt-5 space-y-3">
        @foreach($payments as $payment)
            <div class="rounded-xl border border-zinc-200 p-4 dark:border-white/10">
                <div class="font-semibold">{{ $payment->shop->name }} — {{ ucfirst($payment->status) }} — ₱{{ number_format($payment->amount_centavos / 100, 2) }}</div>
                <div class="break-all text-sm text-zinc-500">{{ $payment->gateway_ref }} · {{ $payment->paid_at?->toDayDateTimeString() ?? 'Not paid' }}</div>
                @if(str_starts_with($payment->gateway_ref, 'admin:'))
                    <div class="mt-2 rounded-lg bg-amber-500/10 px-3 py-2 text-sm"><span class="font-semibold text-amber-500">Admin grant</span>{{ $payment->notes ? ' — '.$payment->notes : '' }}</div>
                @endif
            </div>
        @endforeach
        {{ $payments->links() }}
    </div>
</x-layouts::app>
