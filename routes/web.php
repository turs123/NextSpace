<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;

// Login Admin
Route::view('/admin/login', 'admin.login')->name('login');

// Proses login sementara untuk uji tampilan
Route::post('/admin/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    return redirect('/admin/dashboard');
});

// Halaman Admin lainnya
foreach (['dashboard', 'pesanan', 'distributor', 'laporan'] as $page) {
    Route::view("/admin/$page", "admin.$page");
}

// Manajemen Produk
Route::get('/admin/produk', [ProductController::class, 'index']);


// Tambah Produk
Route::get('/admin/produk/tambah', [ProductController::class, 'create']);
Route::post('/admin/produk', [ProductController::class, 'store']);

// Edit dan Update Produk
Route::get('/admin/produk/{id}/edit', [ProductController::class, 'edit']);
Route::put('/admin/produk/{id}', [ProductController::class, 'update']);

Route::delete('/admin/produk/{id}', [ProductController::class, 'destroy']);

// Detail Pesanan
Route::view('/admin/pesanan/detail', 'admin.pesanan-detail');

// Login Distributor
Route::view('/distributor/login', 'distributor.login');

// Halaman Distributor
foreach (['dashboard', 'katalog', 'keranjang', 'pesanan', 'tagihan'] as $page) {
    Route::view("/distributor/$page", "distributor.$page");
}

// Detail Katalog Distributor
Route::view('/distributor/katalog/detail', 'distributor.produk-detail');
