<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Seller;
use App\Http\Controllers\StoreRegistrationController;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::controller(CartController::class)->prefix('cart')->name('cart.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/add/{product}', 'add')->name('add');
    Route::patch('/{product}', 'update')->name('update');
    Route::delete('/{product}', 'remove')->name('remove');
});

// ---------- Tamu (belum login) ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/daftar-toko', [StoreRegistrationController::class, 'create'])->name('stores.create');
    Route::post('/daftar-toko', [StoreRegistrationController::class, 'store'])->name('stores.store');
});

// ---------- Sudah login ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
});

// ---------- Pembeli ----------
// Checkout: cek login dengan alert (login.alert), lalu pastikan role pembeli.
Route::post('/checkout', [CheckoutController::class, 'store'])
    ->middleware(['login.alert', 'role:buyer'])
    ->name('checkout');

Route::middleware(['auth', 'role:buyer'])->group(function () {
    Route::get('/pesanan-saya', [OrderController::class, 'index'])->name('orders.index');
});

// ---------- Penjual ----------
Route::middleware(['auth', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/', [Seller\DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('store.approved')->group(function () {
        Route::resource('products', Seller\ProductController::class)->except('show');
        Route::get('/orders', [Seller\OrderController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{order}', [Seller\OrderController::class, 'update'])->name('orders.update');
    });
});

// ---------- Admin ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/stores/{store}', [Admin\StoreController::class, 'update'])->name('stores.update');
    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
});
