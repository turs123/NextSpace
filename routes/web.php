<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DistributorOrderController;

Route::view('/admin/login', 'admin.login')->name('admin.login');

// Auth User
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

// Hanya untuk uji tampilan, ganti dengan Auth::attempt
Route::post('/admin/login', function (Request $request) {
    $request->validate(['email' => 'required|email', 'password' => 'required']);
    return redirect('/admin/dashboard');
});

foreach (['dashboard', 'produk', 'pesanan', 'distributor', 'laporan'] as $page) {
    Route::view("/admin/$page", "admin.$page");
}
Route::view('/admin/produk/tambah', 'admin.produk-tambah');
Route::view('/admin/pesanan/detail', 'admin.pesanan-detail');

Route::view('/distributor/login', 'distributor.login');
foreach (['dashboard', 'katalog', 'keranjang', 'pesanan', 'tagihan'] as $page) {
    Route::view("/distributor/$page", "distributor.$page");
}
Route::view('/distributor/katalog/detail', 'distributor.produk-detail');

// User
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');

Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
});

// Distributor
Route::middleware(['auth'])->prefix('distributor')->name('distributor.')->group(function () {
    Route::get('/orders', [DistributorOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [DistributorOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{id}/status', [DistributorOrderController::class, 'updateStatus'])->name('orders.status');
});

Route::middleware(['auth'])->prefix('api/distributor')->name('api.distributor.')->group(function () {
    Route::get('/orders', [DistributorOrderController::class, 'apiIndex'])->name('orders.index');
    Route::get('/orders/summary', [DistributorOrderController::class, 'apiSummary'])->name('orders.summary');
    Route::get('/orders/{id}', [DistributorOrderController::class, 'apiShow'])->name('orders.show');
    Route::patch('/orders/{id}/status', [DistributorOrderController::class, 'apiUpdateStatus'])->name('orders.status');
});
