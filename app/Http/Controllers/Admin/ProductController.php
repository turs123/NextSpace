<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Menampilkan daftar produk
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Pencarian produk berdasarkan nama atau SKU
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('id_product', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('category')) {
            $query->where('id_category', $request->category);
        }

        $products = $query->latest()->paginate(10);

        $categories = Category::orderBy('nama_category')->get();

        return view('admin.produk', compact(
            'products',
            'categories'
        ));
    }

    // Menampilkan halaman tambah produk
    public function create()
    {
        $categories = Category::orderBy('nama_category')->get();

        return view('admin.produk-tambah', compact('categories'));
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_product' => 'required|string|max:10|unique:products,id_product',
            'id_category' => 'required|exists:categories,id_category',
            'brand' => 'required|string|max:50',
            'nama_produk' => 'required|string|max:150',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'berat_gram' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Membuat slug produk
        $validated['slug'] = Str::slug($validated['nama_produk'])
            . '-' . Str::slug($validated['id_product']);

        // Upload gambar produk
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('produk', 'public');
        }

        // Menyimpan produk ke database
        Product::create($validated);

        return redirect('admin/produk')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    // Menampilkan halaman edit produk
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::orderBy('nama_category')->get();

        return view('admin.produk-edit', compact(
            'product',
            'categories'
        ));
    }

    // Memperbarui data produk
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'id_category' => 'required|exists:categories,id_category',
            'brand' => 'required|string|max:50',
            'nama_produk' => 'required|string|max:150',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'berat_gram' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['slug'] = \Illuminate\Support\Str::slug(
            $validated['nama_produk']
        ) . '-' . \Illuminate\Support\Str::slug($product->id_product);

        if ($request->hasFile('gambar')) {
            if ($product->gambar) {
                \Illuminate\Support\Facades\Storage::disk('public')
                    ->delete($product->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('produk', 'public');
        }

        $product->update($validated);

        return redirect('admin/produk')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    // Menghapus produk
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Simpan lokasi gambar sebelum produk dihapus
        $gambar = $product->gambar;

        // Hapus data produk
        $product->delete();

        // Hapus file gambar produk jika tersedia
        if ($gambar) {
            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($gambar);
        }

        return redirect('admin/produk')
            ->with('success', 'Produk berhasil dihapus!');
    }

}
