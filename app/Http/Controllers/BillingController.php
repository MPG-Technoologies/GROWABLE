<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Shop;
use App\Models\SubscriptionPayment;
use App\Services\PayMongoGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function overview(Request $request): View
    {
        $shops = $request->user()->shops()
            ->with(['subscription.plan'])
            ->latest()
            ->get();

        return view('dashboard.billing', [
            'shops' => $shops,
            'plans' => Plan::where('is_active', true)->orderBy('monthly_price_centavos')->get(),
        ]);
    }

    public function show(Request $request, Shop $shop): View
    {
        abort_unless($shop->user_id === $request->user()->id, 403);
        $shop->load('subscription.plan');

        return view('billing.show', [
            'shop' => $shop,
            'plans' => Plan::where('is_active', true)->orderBy('monthly_price_centavos')->get(),
        ]);
    }

    public function extend(Request $request, Shop $shop, PayMongoGateway $gateway): RedirectResponse
    {
        abort_unless($shop->user_id === $request->user()->id, 403);
        $data = $request->validate([
            'plan_id' => ['required', 'exists:plans,id'],
            'months' => ['required', 'integer', 'in:1,12'],
        ]);
        $plan = Plan::where('id', $data['plan_id'])->where('is_active', true)->firstOrFail();

        $amount = $data['months'] === 12
            ? $plan->yearlyPriceCentavos()
            : $plan->monthly_price_centavos * $data['months'];

        $payment = SubscriptionPayment::create([
            'shop_id' => $shop->id,
            'plan_id' => $plan->id,
            'amount_centavos' => $amount,
            'months' => $data['months'],
            'gateway_ref' => (string) Str::uuid(),
            'gateway' => 'paymongo',
            'status' => 'pending',
        ]);

        $checkout = $gateway->checkout(
            $payment->gateway_ref,
            $amount,
            "{$plan->name} - {$shop->name}",
            route('dashboard.shops.billing', $shop).'?payment=success',
            route('dashboard.shops.billing', $shop).'?payment=cancelled',
        );

        $payment->update(['provider_ref' => $checkout['provider_ref']]);

        if (! $checkout['checkout_url']) {
            return back()->withErrors(['payment' => 'Payment gateway did not return a checkout URL.']);
        }

        return redirect()->away($checkout['checkout_url']);
    }

    public function webhook(Request $request, PayMongoGateway $gateway)
    {
        abort_unless($gateway->verifySignature($request->getContent(), $request->header('paymongo-signature')), 401);

        $event = $request->json('data.attributes');
        $providerRef = $request->json('data.attributes.data.id')
            ?? $request->json('data.attributes.data.attributes.checkout_session_id')
            ?? null;
        $payment = $providerRef
            ? SubscriptionPayment::where('provider_ref', $providerRef)->lockForUpdate()->first()
            : null;

        if (! $payment) {
            $reference = $request->json('data.attributes.data.attributes.reference_number');
            $payment = $reference
                ? SubscriptionPayment::where('gateway_ref', $reference)->lockForUpdate()->first()
                : null;
        }

        if (! $payment) {
            return response('', 404);
        }

        $eventType = $request->json('data.attributes.type');
        if (str_contains((string) $eventType, 'failed') || str_contains((string) $eventType, 'cancelled')) {
            $payment->update(['status' => 'failed']);
            return response('', 200);
        }

        if ($payment->status === 'paid') {
            return response('', 200);
        }

        DB::transaction(function () use ($payment) {
            $payment->update(['status' => 'paid', 'paid_at' => now()]);
            $subscription = $payment->shop->subscription()->firstOrCreate([]);
            $subscription->extend($payment->plan, $payment->months);
        });

        return response('', 200);
    }
}
