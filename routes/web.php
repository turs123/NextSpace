<?php

use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DistributorOrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaymentController;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/homepage', function () {
    $featuredProducts = Product::latest()->take(4)->get();

    return view('landingpage', compact('featuredProducts'));
})->name('home');

Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
Route::view('/admin/login', 'admin.login')->name('admin.login');

Route::post('/admin/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    return redirect('/admin/dashboard');
});

foreach (['dashboard', 'laporan'] as $page) {
    Route::view("/admin/$page", "admin.$page");
}

Route::get('/admin/distributor', [UserController::class, 'index']);

Route::get('/admin/produk', [AdminProductController::class, 'index']);
Route::get('/admin/produk/tambah', [AdminProductController::class, 'create']);
Route::post('/admin/produk', [AdminProductController::class, 'store']);
Route::get('/admin/produk/{id}/edit', [AdminProductController::class, 'edit']);
Route::put('/admin/produk/{id}', [AdminProductController::class, 'update']);
Route::delete('/admin/produk/{id}', [AdminProductController::class, 'destroy']);

Route::get('/admin/pesanan', [OrderController::class, 'index'])
    ->name('admin.pesanan.index');
Route::get('/admin/pesanan/{id}', [OrderController::class, 'show'])
    ->name('admin.pesanan.show');
Route::put('/admin/pesanan/{id}/status', [OrderController::class, 'updateStatus'])
    ->name('admin.pesanan.update-status');
Route::delete('/admin/pesanan/{id}', [OrderController::class, 'destroy'])
    ->name('admin.pesanan.destroy');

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

Route::view('/distributor/login', 'distributor.login');

foreach (['dashboard', 'katalog', 'keranjang', 'pesanan', 'tagihan'] as $page) {
    Route::view("/distributor/$page", "distributor.$page");
}

Route::view('/distributor/katalog/detail', 'distributor.produk-detail');

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::match(['get', 'post'], '/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin');
    })->name('index');
});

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

Route::get('/payment/{orderNumber}', [PaymentController::class, 'pay'])->name('payment.pay');
Route::get('/payment/{orderNumber}/success', [PaymentController::class, 'success'])->name('payment.success');

Route::get('/orders', [PaymentController::class, 'orders'])->name('orders.index');

require __DIR__.'/auth.php';