<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Models\Product;
use App\Models\Category;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $visits = session()->get('catalog_visits', 0) + 1;
        session()->put('catalog_visits', $visits);

        $query = Product::query();

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($q) use ($term) {
                $q->where('nama_produk', 'like', "%{$term}%")
                    ->orWhere('deskripsi', 'like', "%{$term}%")
                    ->orWhere('brand', 'like', "%{$term}%");
            });
        }

        if ($request->filled('kategori')) {
            $kategori = (array) $request->kategori;
            $query->whereIn('id_category', $kategori);
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
            Cookie::queue('last_brand', $request->brand, 60 * 24 * 7);
        }

        if ($request->filled('min_harga')) {
            $query->where('harga', '>=', (int) $request->min_harga);
        }

        if ($request->filled('max_harga')) {
            $query->where('harga', '<=', (int) $request->max_harga);
        }

        $products = $query->latest()->get();
        $categories = Category::all();
        $brands = Product::select('brand')->distinct()->whereNotNull('brand')->pluck('brand');

        $recentIds = json_decode($request->cookie('recently_viewed', '[]'), true);
        $recentlyViewed = is_array($recentIds) && count($recentIds) > 0
            ? Product::whereIn('id_product', $recentIds)->get()
            : collect();

        $lastBrand = $request->cookie('last_brand');

        return view('catalog', compact('products', 'categories', 'brands', 'recentlyViewed', 'lastBrand'));
    }
}