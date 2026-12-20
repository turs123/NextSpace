<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Models\Product;

class ProductController extends Controller
{
    public function show(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $recentIds = json_decode($request->cookie('recently_viewed', '[]'), true);
        if (!is_array($recentIds)) {
            $recentIds = [];
        }

        $recentIds = array_values(array_diff($recentIds, [$product->id_product]));
        array_unshift($recentIds, $product->id_product);
        $recentIds = array_slice($recentIds, 0, 4);

        Cookie::queue('recently_viewed', json_encode($recentIds), 60 * 24 * 7);

        $related = Product::where('id_category', $product->id_category)
            ->where('id_product', '!=', $product->id_product)
            ->limit(4)
            ->get();

        return view('product', compact('product', 'related'));
    }
}
