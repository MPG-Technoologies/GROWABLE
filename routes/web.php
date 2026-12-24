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
Route::get('/r/{token}', QrRedirectController::class)
    ->middleware('throttle:30,1')
    ->name('review.redirect');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [ShopController::class, 'dashboard'])->name('dashboard');
    Route::get('dashboard/shops', [ShopController::class, 'shops'])->name('dashboard.shops');
    Route::get('dashboard/shops/create', [ShopController::class, 'create'])->name('dashboard.shops.create');
    Route::post('dashboard/shops', [ShopController::class, 'store'])->name('dashboard.shops.store');
    Route::get('dashboard/shops/{shop}/client', [\App\Http\Controllers\ShopEditController::class, 'client'])->name('dashboard.shops.client');
    Route::get('dashboard/shops/{shop}/edit', [\App\Http\Controllers\ShopEditController::class, 'edit'])->name('dashboard.shops.edit');
    Route::put('dashboard/shops/{shop}', [\App\Http\Controllers\ShopEditController::class, 'update'])->name('dashboard.shops.update');
    Route::get('dashboard/shops/{shop}/qr/download', [\App\Http\Controllers\ShopEditController::class, 'downloadQr'])->name('dashboard.shops.qr.download');
    Route::view('dashboard/reviews', 'dashboard.reviews')->name('dashboard.reviews');
    Route::view('dashboard/analytics', 'dashboard.analytics')->name('dashboard.analytics');
});

require __DIR__.'/settings.php';
