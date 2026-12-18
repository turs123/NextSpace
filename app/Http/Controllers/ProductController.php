<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show(string $id)
    {
        $product = Product::findOrFail($id);

        $related = Product::where('id_category', $product->id_category)
            ->where('id_product', '!=', $product->id_product)
            ->limit(4)
            ->get();

        return view('product', compact('product', 'related'));
    }
}