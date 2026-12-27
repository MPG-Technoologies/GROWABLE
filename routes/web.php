<?php

use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\PublicShopController;
use App\Http\Controllers\QrRedirectController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicShopController::class, 'landing'])->name('home');
Route::get('/about', [PublicPageController::class, 'about'])->name('about');
Route::get('/services', [PublicPageController::class, 'services'])->name('services');
Route::get('/shops', [PublicShopController::class, 'index'])->name('shops.index');
Route::get('/shops/{shop:slug}', [PublicShopController::class, 'show'])->name('shops.show');
Route::get('/r/{token}/{customerToken?}', QrRedirectController::class)
    ->middleware('throttle:30,1')
    ->name('review.redirect');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [ShopController::class, 'dashboard'])->name('dashboard');
    Route::get('dashboard/shops', [ShopController::class, 'shops'])->name('dashboard.shops');
    Route::get('dashboard/shops/create', [ShopController::class, 'create'])->name('dashboard.shops.create');
    Route::post('dashboard/shops', [ShopController::class, 'store'])->name('dashboard.shops.store');
    Route::get('dashboard/shops/{shop}/client', [\App\Http\Controllers\ShopEditController::class, 'client'])->name('dashboard.shops.client');
    Route::post('dashboard/shops/{shop}/publish', [\App\Http\Controllers\ShopEditController::class, 'publish'])->name('dashboard.shops.publish');
    Route::get('dashboard/shops/{shop}/edit', [\App\Http\Controllers\ShopEditController::class, 'edit'])->name('dashboard.shops.edit');
    Route::put('dashboard/shops/{shop}', [\App\Http\Controllers\ShopEditController::class, 'update'])->name('dashboard.shops.update');
    Route::get('dashboard/shops/{shop}/qr/download', [\App\Http\Controllers\ShopEditController::class, 'downloadQr'])->name('dashboard.shops.qr.download');
    Route::get('dashboard/shops/{shop}/billing', [\App\Http\Controllers\BillingController::class, 'show'])->name('dashboard.shops.billing');
    Route::post('dashboard/shops/{shop}/billing/extend', [\App\Http\Controllers\BillingController::class, 'extend'])->name('dashboard.shops.billing.extend');
    Route::get('dashboard/shops/{shop}/customers', [\App\Http\Controllers\ShopEditController::class, 'customers'])->name('dashboard.shops.customers');
    Route::post('dashboard/shops/{shop}/customers', [\App\Http\Controllers\ShopEditController::class, 'storeCustomer'])->name('dashboard.shops.customers.store');
    Route::post('dashboard/shops/{shop}/customers/{customer}/send', [\App\Http\Controllers\ShopEditController::class, 'sendCustomerLink'])->name('dashboard.shops.customers.send');
    Route::get('dashboard/shops/{shop}/customers/{customer}/qr', [\App\Http\Controllers\ShopEditController::class, 'customerQr'])->name('dashboard.shops.customers.qr');
    Route::get('dashboard/inbox', [\App\Http\Controllers\InboxController::class, 'index'])->name('dashboard.inbox');
    Route::get('dashboard/inbox/{notification}/open', [\App\Http\Controllers\InboxController::class, 'open'])->name('dashboard.inbox.open');
    Route::get('dashboard/billing', [\App\Http\Controllers\BillingController::class, 'overview'])->name('dashboard.billing');
    Route::get('dashboard/help', [\App\Http\Controllers\HelpController::class, 'index'])->name('dashboard.help');
});

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('analytics', [\App\Http\Controllers\AdminController::class, 'analytics'])->name('admin.analytics');
    Route::get('audit-log', [\App\Http\Controllers\AdminController::class, 'auditLog'])->name('admin.audit-log');
    Route::get('settings', [\App\Http\Controllers\AdminController::class, 'settings'])->name('admin.settings');
    Route::post('settings', [\App\Http\Controllers\AdminController::class, 'updateSettings'])->name('admin.settings.update');
    Route::get('plans', [\App\Http\Controllers\AdminController::class, 'plans'])->name('admin.plans');
    Route::post('plans', [\App\Http\Controllers\AdminController::class, 'storePlan'])->name('admin.plans.store');
    Route::put('plans/{plan}', [\App\Http\Controllers\AdminController::class, 'updatePlan'])->name('admin.plans.update');
    Route::get('subscriptions', [\App\Http\Controllers\AdminController::class, 'subscriptions'])->name('admin.subscriptions');
    Route::post('shops/{shop}/subscription', [\App\Http\Controllers\AdminController::class, 'grantSubscription'])->name('admin.shops.subscription');
    Route::get('payments', [\App\Http\Controllers\AdminController::class, 'payments'])->name('admin.payments');
    Route::get('shops', [\App\Http\Controllers\AdminController::class, 'shops'])->name('admin.shops');
    Route::post('shops/{shop}/status', [\App\Http\Controllers\AdminController::class, 'setShopStatus'])->name('admin.shops.status');
});

Route::post('billing/webhook', [\App\Http\Controllers\BillingController::class, 'webhook'])->name('billing.webhook');

require __DIR__.'/settings.php';
