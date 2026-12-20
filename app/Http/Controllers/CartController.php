<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class CartController extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('username')) {
            return $request->ajax()
                ? response()->json(['message' => 'Unauthenticated'], 401)
                : back()->with('error', 'Silakan login terlebih dahulu untuk menambah keranjang.');
        }

        $cart = session()->get('cart', []);

        if ($request->has('add')) {
            $id = $request->add;
            $prod = Product::find($id);

            if ($prod) {
                $qtySekarang = $cart[$id] ?? 0;
                if ($qtySekarang < $prod->stok) {
                    $cart[$id] = $qtySekarang + 1;
                    session()->put('cart', $cart);
                    session()->flash('success', 'Produk berhasil ditambahkan ke keranjang!');
                } else {
                    session()->flash('error', 'Stok produk tidak mencukupi.');
                }
            }
        }

        if ($request->has('remove')) {
            $id = $request->remove;

            if (isset($cart[$id])) {
                $cart[$id]--;
                if ($cart[$id] <= 0) {
                    unset($cart[$id]);
                }
                session()->put('cart', $cart);
                session()->flash('success', 'Jumlah produk di keranjang diperbarui.');
            }
        }

        if ($request->ajax()) {
            return response()->json(['ok' => true]);
        }

        return back();
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        $username = session('username');

        if (empty($cart) || !$username) {
            return back()->with('error', 'Keranjang kosong atau Anda belum login.');
        }

        $user = DB::table('users')->where('username', $username)->first();
        if (!$user) {
            return back()->with('error', 'Data pengguna tidak ditemukan.');
        }

        $lastOrder = DB::table('orders')->orderBy('id_order', 'desc')->first();
        $nextOrderNum = $lastOrder ? ((int) substr($lastOrder->id_order, 3)) + 1 : 1;
        $idOrder = 'ORD' . str_pad($nextOrderNum, 3, '0', STR_PAD_LEFT);

        $grandTotal = 0;
        $items = [];

        foreach ($cart as $pid => $qty) {
            $prod = Product::find($pid);
            if ($prod && $prod->stok >= $qty) {
                $subtotal = $prod->harga * $qty;
                $grandTotal += $subtotal;
                $items[] = [
                    'product' => $prod,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ];
            }
        }

        if (empty($items)) {
            return back()->with('error', 'Stok produk tidak mencukupi untuk checkout.');
        }

        DB::table('orders')->insert([
            'id_order' => $idOrder,
            'id_user' => $user->id_user,
            'tgl_order' => now(),
            'grandtotal' => $grandTotal,
        ]);

        $lastDetail = DB::table('order_details')->orderBy('id_detail', 'desc')->first();
        $nextDetailNum = $lastDetail ? ((int) substr($lastDetail->id_detail, 3)) + 1 : 1;

        foreach ($items as $item) {
            $idDetail = 'DTL' . str_pad($nextDetailNum++, 3, '0', STR_PAD_LEFT);

            DB::table('order_details')->insert([
                'id_detail' => $idDetail,
                'id_order' => $idOrder,
                'id_product' => $item['product']->id_product,
                'qty' => $item['qty'],
                'subtotal' => $item['subtotal'],
            ]);

            $item['product']->decrement('stok', $item['qty']);
        }

        session()->forget('cart');

        return back()->with('success', 'Checkout berhasil! Pesanan ' . $idOrder . ' telah dibuat.');
    }
}
