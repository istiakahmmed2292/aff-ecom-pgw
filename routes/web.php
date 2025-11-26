<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\AffiliateController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminDamageController;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Products
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');

// Checkout (requires auth)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/order/success/{order}', [CheckoutController::class, 'success'])->name('order.success');
});

// Payment
Route::middleware('auth')->group(function () {
    Route::get('/payment/bkash/{order}', [PaymentController::class, 'bkash'])->name('payment.bkash');
    Route::get('/payment/bkash/callback', [PaymentController::class, 'bkashCallback'])->name('bkash.callback');
    Route::get('/payment/failed', [PaymentController::class, 'failed'])->name('payment.failed');
});

// User Dashboard
Route::middleware('auth')->prefix('dashboard')->name('user.')->group(function () {
    Route::get('/', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [UserDashboardController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [UserDashboardController::class, 'orderShow'])->name('order.show');
    Route::post('/orders/{order}/cancel', [UserDashboardController::class, 'orderCancel'])->name('order.cancel');
    Route::get('/returns', [UserDashboardController::class, 'returns'])->name('returns');
    Route::post('/returns', [UserDashboardController::class, 'createReturn'])->name('returns.create');
    Route::get('/profile', [UserDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserDashboardController::class, 'updateProfile'])->name('profile.update');
});

// Affiliate
Route::middleware('auth')->prefix('affiliate')->name('affiliate.')->group(function () {
    Route::get('/dashboard', [AffiliateController::class, 'dashboard'])->name('dashboard');
    Route::post('/create', [AffiliateController::class, 'create'])->name('create');
    Route::post('/withdraw', [AffiliateController::class, 'withdraw'])->name('withdraw');
});

// Affiliate tracking (public)
Route::get('/ref/{referralCode}', [AffiliateController::class, 'track'])->name('affiliate.track');

// Admin Dashboard
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Products
    Route::resource('products', AdminProductController::class);
    
    // Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    
    // Returns
    Route::get('/returns', [AdminOrderController::class, 'returns'])->name('returns.index');
    Route::get('/returns/{return}', [AdminOrderController::class, 'returnShow'])->name('returns.show');
    Route::put('/returns/{return}/status', [AdminOrderController::class, 'updateReturnStatus'])->name('returns.updateStatus');
    
    // Damages
    Route::get('/damages', [AdminDamageController::class, 'index'])->name('damages.index');
    Route::get('/damages/create', [AdminDamageController::class, 'create'])->name('damages.create');
    Route::post('/damages', [AdminDamageController::class, 'store'])->name('damages.store');
    Route::delete('/damages/{damage}', [AdminDamageController::class, 'destroy'])->name('damages.destroy');
});

// Authentication routes (Laravel Breeze/Jetstream or custom)
require __DIR__.'/auth.php';
