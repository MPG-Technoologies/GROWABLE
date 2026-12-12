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
    Route::post('dashboard/shops', [ShopController::class, 'store'])->name('dashboard.shops.store');
});

require __DIR__.'/settings.php';
