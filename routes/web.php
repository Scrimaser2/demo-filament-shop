<?php

use App\Presentation\Storefront\Controllers\CartController;
use App\Presentation\Storefront\Controllers\CatalogController;
use App\Presentation\Storefront\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/products/{slug}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/admin/catalog-preview/{productId}', [CatalogController::class, 'preview'])
    ->whereNumber('productId')
    ->middleware('auth:admin')
    ->name('catalog.preview');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/items', [CartController::class, 'store'])->name('cart.items.store');
Route::patch('/cart/items/{productId}', [CartController::class, 'update'])->name('cart.items.update');
Route::delete('/cart/items/{productId}', [CartController::class, 'destroy'])->name('cart.items.destroy');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/orders/{number}', [CheckoutController::class, 'show'])->name('orders.show');

Route::middleware(['auth:customer', 'verified:customer'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
