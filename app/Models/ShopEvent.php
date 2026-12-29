<?php

namespace App\Models;

use App\Support\ShopCache;
use Illuminate\Database\Eloquent\Model;

class ShopEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'shop_id', 'event_type', 'source', 'medium', 'session_id', 'ip_address', 'user_agent', 'created_at',
    ];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::created(function (ShopEvent $event) {
            ShopCache::invalidateShop($event->shop_id, false);

            if ($event->event_type !== 'qr_scan') {
                return;
            }

            $count = static::where('shop_id', $event->shop_id)->where('event_type', 'qr_scan')->count();
            if (! in_array($count, [100, 500, 1000], true)) {
                return;
            }

            $shop = $event->shop()->first();
            if (! $shop?->owner) {
                return;
            }

            AppNotification::create([
                'user_id' => $shop->owner->id,
                'shop_id' => $shop->id,
                'type' => 'qr_milestone',
                'title' => "QR milestone: {$count} scans",
                'message' => "{$shop->name} reached {$count} QR scans.",
                'tab' => 'usage',
                'is_read' => false,
            ]);
        });
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
