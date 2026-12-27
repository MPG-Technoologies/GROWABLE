<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\ShopCustomer;
use App\Models\ShopEvent;
use Illuminate\Http\Request;

class QrRedirectController extends Controller
{
    public function __invoke(Request $request, string $token, ?string $customerToken = null)
    {
        $shop = Shop::active()->with('subscription')->where('qr_token', $token)->firstOrFail();
        if ($shop->subscription && ! $shop->subscription->qrWorks()) {
            abort(404);
        }

        if ($customerToken) {
            $customer = ShopCustomer::where('shop_id', $shop->id)
                ->where('link_token', $customerToken)
                ->first();
            $customer?->markReached();
        }

        $source = $request->query('source', 'qr');
        if (! in_array($source, ['qr', 'direct', 'search', 'shared_link'], true)) {
            $source = 'qr';
        }

        $sessionId = $request->session()->getId();
        $deduplicationKey = $sessionId;
        $recent = ShopEvent::where('shop_id', $shop->id)
            ->whereIn('event_type', ['qr_scan', 'link_click'])
            ->where('session_id', $deduplicationKey)
            ->where('created_at', '>=', now()->subMinutes(30))
            ->exists();

        if (! $recent) {
            ShopEvent::create([
                'shop_id' => $shop->id,
                'event_type' => $source === 'qr' ? 'qr_scan' : 'link_click',
                'source' => $source,
                'medium' => $request->query('medium'),
                'session_id' => $deduplicationKey,
                'ip_address' => (string) $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);

            ShopEvent::create([
                'shop_id' => $shop->id,
                'event_type' => 'google_redirect',
                'source' => $source,
                'medium' => $request->query('medium'),
                'session_id' => $deduplicationKey,
                'ip_address' => (string) $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);
        }

        $target = $shop->google_review_url ?: 'https://www.google.com/search?q='.urlencode($shop->name);

        return redirect()->away($target);
    }
}
