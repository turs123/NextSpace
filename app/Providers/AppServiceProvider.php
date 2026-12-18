<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Category;
use App\Models\Product;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('navbar', function ($view) {
            $navCategories = Category::all();
            $cartSession = session('cart', []);
            $cartItems = [];
            $cartGrandTotal = 0;
            $totalCartItems = 0;

            foreach ($cartSession as $pid => $qty) {
                $prod = Product::find($pid);
                if ($prod) {
                    $subtotal = $prod->harga * $qty;
                    $cartItems[] = [
                        'id_product' => $prod->id_product,
                        'nama_produk' => $prod->nama_produk,
                        'gambar' => $prod->gambar,
                        'harga' => $prod->harga,
                        'qty' => $qty,
                        'subtotal' => $subtotal,
                    ];
                    $cartGrandTotal += $subtotal;
                    $totalCartItems += $qty;
                }
            }

            $view->with(compact('navCategories', 'cartItems', 'cartGrandTotal', 'totalCartItems'));
        });
    }
}