<?php

namespace App\Http\Controllers;

use App\Actions\Shop\GrantSubscription;
use App\Enums\Feature;
use App\Models\AdminAction;
use App\Models\AppNotification;
use App\Models\GoogleRatingSnapshot;
use App\Models\Plan;
use App\Models\Shop;
use App\Models\ShopEvent;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Support\Setting;
use App\Support\ShopCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    private function audit(Request $request, string $action, Shop|Plan|null $target, ?string $notes = null, array $metadata = []): void
    {
        AdminAction::create([
            'actor_id' => $request->user()->id,
            'action_type' => $action,
            'target_type' => $target ? class_basename($target) : null,
            'target_id' => $target?->id,
            'notes' => $notes,
            'metadata' => $metadata ?: null,
            'created_at' => now(),
        ]);
    }

    public function auditLog(Request $request): View
    {
        $actionTypes = AdminAction::select('action_type')->distinct()->pluck('action_type');

        $actions = AdminAction::with('actor')
            ->when($request->action_type, fn ($query, $type) => $query->where('action_type', $type))
            ->when($request->target_type, fn ($query, $type) => $query->where('target_type', $type))
            ->latest()
            ->paginate(50)
            ->withQueryString();

        return view('admin.audit-log', compact('actions', 'actionTypes'));
    }

    public function grantSubscription(Request $request, Shop $shop, GrantSubscription $action): RedirectResponse
    {
        $data = $request->validate([
            'plan_id' => ['nullable', 'exists:plans,id'],
            'days' => ['required', 'integer', 'min:1', 'max:7'],
            'comment' => ['nullable', 'string', 'max:255'],
        ]);

        $action->handle(
            $shop,
            isset($data['plan_id']) ? Plan::find($data['plan_id']) : null,
            $data['days'],
            $data['comment'] ?? null,
        );
        $this->audit($request, 'grant_subscription', $shop, $data['comment'] ?? null, ['days' => $data['days']]);
        ShopCache::invalidateAdmin();

        return back()->with('status', 'Subscription extended.');
    }

    public function dashboard(): View
    {
        $counts = Cache::remember('admin:dashboard:counts', 60, function (): array {
            $activeSubscriptions = Subscription::where(function ($query) {
                $query->where('trial_ends_at', '>', now())
                    ->orWhere('paid_until', '>', now());
            })->count();

            $paymentCounts = SubscriptionPayment::selectRaw('status, COUNT(*) as aggregate')
                ->whereIn('status', ['pending', 'paid'])
                ->groupBy('status')
                ->pluck('aggregate', 'status');

            return [
                'shops' => Shop::count(),
                'subscriptions' => Subscription::count(),
                'active_subscriptions' => $activeSubscriptions,
                'plans' => Plan::count(),
                'pending_payments' => (int) ($paymentCounts['pending'] ?? 0),
                'paid_payments' => (int) ($paymentCounts['paid'] ?? 0),
            ];
        });

        return view('admin.dashboard', [
            'counts' => $counts,
            'recentPayments' => SubscriptionPayment::with(['shop', 'plan'])->latest()->limit(5)->get(),
        ]);
    }

    public function analytics(): View
    {
        $metrics = Cache::remember('admin:analytics:metrics', 120, function (): array {
            $eventCounts = ShopEvent::selectRaw('event_type, COUNT(*) as aggregate')
                ->whereIn('event_type', ['profile_view', 'qr_scan', 'google_redirect'])
                ->groupBy('event_type')
                ->pluck('aggregate', 'event_type');

            return [
                'counts' => [
                    'shops' => Shop::count(),
                    'clients' => User::where('role', 'client')->count(),
                    'views' => (int) ($eventCounts['profile_view'] ?? 0),
                    'scans' => (int) ($eventCounts['qr_scan'] ?? 0),
                    'redirects' => (int) ($eventCounts['google_redirect'] ?? 0),
                ],
                'ratingDistribution' => GoogleRatingSnapshot::selectRaw('ROUND(rating) as rating, COUNT(*) as count')
                    ->groupByRaw('ROUND(rating)')
                    ->orderByRaw('ROUND(rating)')
                    ->pluck('count', 'rating')
                    ->all(),
            ];
        });

        return view('admin.analytics', [
            'counts' => $metrics['counts'],
            'mostActive' => Shop::withCount(['events'])->orderByDesc('events_count')->limit(10)->get(),
            'ratingDistribution' => collect($metrics['ratingDistribution']),
        ]);
    }

    public function settings(): View
    {
        $keys = ['trial_days', 'trial_plan_id', 'qr_grace_days', 'reminder_upcoming_days', 'reminder_window_days'];
        $settings = collect($keys)->mapWithKeys(fn ($key) => [$key => Setting::get($key, match ($key) {
            'trial_days' => 14,
            'qr_grace_days' => 7,
            'reminder_upcoming_days' => 7,
            'reminder_window_days' => 7,
            default => null,
        })]);

        return view('admin.settings', ['settings' => $settings, 'plans' => Plan::orderBy('name')->get()]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'trial_days' => ['required', 'integer', 'min:1'],
            'trial_plan_id' => ['nullable', 'integer', 'exists:plans,id'],
            'qr_grace_days' => ['required', 'integer', 'min:0'],
            'reminder_upcoming_days' => ['required', 'integer', 'min:0'],
            'reminder_window_days' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($data as $key => $value) {
            DB::table('system_settings')->updateOrInsert(['key' => $key], [
                'value' => $value,
                'updated_by' => $request->user()->id,
                'updated_at' => now(),
                'created_at' => now(),
            ]);
            Setting::forget($key);
        }
        $this->audit($request, 'update_settings', null, null, $data);

        return back()->with('status', 'Settings saved.');
    }

    public function plans(): View
    {
        return view('admin.plans', ['plans' => Plan::orderBy('name')->get(), 'features' => Feature::cases()]);
    }

    public function storePlan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'monthly_price_centavos' => ['required', 'integer', 'min:0'],
            'yearly_discount_percent' => ['required', 'integer', 'between:0,100'],
            'features' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $plan = Plan::create([
            ...$data,
            'features' => $data['features'] ?? [],
            'is_active' => $request->boolean('is_active'),
        ]);
        $this->audit($request, 'create_plan', $plan);
        ShopCache::invalidateAdmin();

        return back()->with('status', 'Plan created.');
    }

    public function updatePlan(Request $request, Plan $plan): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'monthly_price_centavos' => ['required', 'integer', 'min:0'],
            'yearly_discount_percent' => ['required', 'integer', 'between:0,100'],
            'features' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $plan->update([
            'name' => $data['name'],
            'monthly_price_centavos' => $data['monthly_price_centavos'],
            'yearly_discount_percent' => $data['yearly_discount_percent'],
            'features' => $data['features'] ?? [],
            'is_active' => $request->boolean('is_active'),
        ]);
        $this->audit($request, 'update_plan', $plan, null, $data);
        ShopCache::invalidateAdmin();

        return back()->with('status', 'Plan updated.');
    }

    public function subscriptions(): View
    {
        return view('admin.subscriptions', [
            'subscriptions' => Subscription::with(['shop.owner', 'plan'])->latest()->paginate(25),
            'plans' => Plan::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function payments(): View
    {
        return view('admin.payments', [
            'payments' => SubscriptionPayment::with(['shop.owner', 'plan'])->latest()->paginate(25),
        ]);
    }

    public function shops(): View
    {
        return view('admin.shops', ['shops' => Shop::with(['owner', 'subscription'])->latest()->paginate(25)]);
    }

    public function setShopStatus(Request $request, Shop $shop): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:active,draft,suspended']]);
        $shop->update(['status' => $data['status']]);

        AppNotification::create([
            'user_id' => $shop->user_id,
            'shop_id' => $shop->id,
            'type' => 'shop_status_change',
            'title' => 'Shop status changed',
            'message' => "{$shop->name} status is now {$data['status']}.",
            'tab' => 'overview',
            'is_read' => false,
        ]);
        $this->audit($request, 'update_shop_status', $shop, null, ['status' => $data['status']]);
        ShopCache::invalidateShop($shop->id, true);

        return back()->with('status', 'Shop status updated.');
    }
}
