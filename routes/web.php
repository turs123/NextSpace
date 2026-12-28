<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/admin/login', 'admin.login')->name('login');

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
