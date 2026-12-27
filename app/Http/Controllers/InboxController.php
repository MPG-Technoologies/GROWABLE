<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InboxController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = AppNotification::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('dashboard.inbox', compact('notifications'));
    }

    public function open(Request $request, AppNotification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 403);

        $notification->update(['is_read' => true, 'read_at' => now()]);

        if ($notification->shop_id) {
            $shop = $request->user()->shops()->find($notification->shop_id);
            if ($shop) {
                $tab = $notification->tab ?: 'overview';

                return redirect()->route('dashboard.shops.client', ['shop' => $shop, 'tab' => $tab]);
            }
        }

        return redirect()->route('dashboard.inbox');
    }
}
