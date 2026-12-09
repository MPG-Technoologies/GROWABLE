<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\ShopEvent;
use Illuminate\Http\Request;

class QrRedirectController extends Controller
{
    public function __invoke(Request $request, string $token)
    {
        $shop = Shop::active()->where('qr_token', $token)->firstOrFail();

        $source = $request->query('source', 'qr');
        if (! in_array($source, ['qr', 'direct', 'search', 'shared_link'], true)) {
            $source = 'qr';
        }

        $sessionId = $request->session()->getId();
        $deduplicationKey = $shop->id.':'.$sessionId;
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
