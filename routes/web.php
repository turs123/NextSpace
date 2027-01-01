<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;

// Login Admin
Route::view('/admin/login', 'admin.login')->name('login');

Route::post('/admin/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    return redirect('/admin/dashboard');
});

// Halaman Admin
foreach (['dashboard', 'laporan'] as $page) {
    Route::view("/admin/$page", "admin.$page");
}

Route::get('/admin/distributor', [UserController::class, 'index']);

// ===============================
// ROUTING PRODUK ADMIN
// ===============================

Route::get('/admin/produk', [ProductController::class, 'index']);
Route::get('/admin/produk/tambah', [ProductController::class, 'create']);
Route::post('/admin/produk', [ProductController::class, 'store']);
Route::get('/admin/produk/{id}/edit', [ProductController::class, 'edit']);
Route::put('/admin/produk/{id}', [ProductController::class, 'update']);
Route::delete('/admin/produk/{id}', [ProductController::class, 'destroy']);

// ===============================
// ROUTING PESANAN ADMIN
// ===============================

Route::get('/admin/pesanan', [OrderController::class, 'index'])
    ->name('admin.pesanan.index');

Route::get('/admin/pesanan/{id}', [OrderController::class, 'show'])
    ->name('admin.pesanan.show');

Route::put('/admin/pesanan/{id}/status', [OrderController::class, 'updateStatus'])
    ->name('admin.pesanan.update-status');

Route::delete('/admin/pesanan/{id}', [OrderController::class, 'destroy'])
    ->name('admin.pesanan.destroy');

// ===============================
// ROUTING USER ADMIN
// ===============================

Route::get('/admin/user', [UserController::class, 'index'])
    ->name('admin.user.index');

Route::get('/admin/user/tambah', [UserController::class, 'create'])
    ->name('admin.user.create');

Route::post('/admin/user', [UserController::class, 'store'])
    ->name('admin.user.store');

Route::get('/admin/user/{id}/edit', [UserController::class, 'edit'])
    ->name('admin.user.edit');

Route::put('/admin/user/{id}', [UserController::class, 'update'])
    ->name('admin.user.update');

Route::delete('/admin/user/{id}', [UserController::class, 'destroy'])
    ->name('admin.user.destroy');

// Login Distributor
Route::view('/distributor/login', 'distributor.login');

// Halaman Distributor
foreach (['dashboard', 'katalog', 'keranjang', 'pesanan', 'tagihan'] as $page) {
    Route::view("/distributor/$page", "distributor.$page");
}

// Detail Katalog Distributor
Route::view('/distributor/katalog/detail', 'distributor.produk-detail');
