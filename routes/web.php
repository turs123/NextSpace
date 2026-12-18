<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Models\Product;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/homepage', function () {
    $featuredProducts = Product::orderBy('id_product', 'desc')->take(4)->get();
    return view('landingpage', compact('featuredProducts'));
});

Route::get('/catalog', [CatalogController::class, 'index']);

Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/checkout', [CartController::class, 'checkout']);

Route::get('/product/{id}', [ProductController::class, 'show'])
    ->name('product.show');