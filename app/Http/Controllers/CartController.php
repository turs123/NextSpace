<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return $request->ajax()
                ? response()->json(['message' => 'Unauthenticated'], 401)
                : redirect()->route('login');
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
            return response()->json([
                'ok' => true,
                'cart' => $cart,
                'total_items' => array_sum($cart),
            ]);
        }

        return back();
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        $user = Auth::user();

        if (empty($cart) || !$user) {
            return back()->with('error', 'Keranjang kosong atau Anda belum login.');
        }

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
                    'harga_satuan' => $prod->harga,
                    'subtotal' => $subtotal,
                ];
            }
        }

        if (empty($items)) {
            return back()->with('error', 'Stok produk tidak mencukupi untuk checkout.');
        }

        $userId = $user->id_user ?? $user->user_id ?? $user->id;

        $alamatPengiriman = $request->input('alamat_pengiriman')
            ?: ($user->alamat ?? $user->address ?? 'Belum diisi');

        $noHpPenerima = $request->input('no_hp_penerima')
            ?: ($user->no_hp ?? $user->phone ?? null);

        $catatan = $request->input('catatan');

        $orderNumber = DB::transaction(function () use (
            $userId,
            $grandTotal,
            $items,
            $alamatPengiriman,
            $noHpPenerima,
            $catatan
        ) {
            $lastOrder = DB::table('orders')->orderBy('id', 'desc')->first();
            $nextOrderNum = $lastOrder ? ($lastOrder->id + 1) : 1;
            $orderNumber = 'ORD-' . now()->format('Ymd') . '-' . str_pad($nextOrderNum, 4, '0', STR_PAD_LEFT);

            $now = now();

            $orderId = DB::table('orders')->insertGetId([
                'id_user' => (string) $userId,
                'order_number' => $orderNumber,
                'total_harga' => $grandTotal,
                'status' => 'pending',
                'alamat_pengiriman' => $alamatPengiriman,
                'no_hp_penerima' => $noHpPenerima,
                'catatan' => $catatan,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($items as $item) {
                $productId = $item['product']->id_product ?? $item['product']->id;

                DB::table('order_details')->insert([
                    'order_id' => $orderId,
                    'id_product' => $productId,
                    'qty' => $item['qty'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $item['product']->decrement('stok', $item['qty']);
            }

            return $orderNumber;
        });

        session()->forget('cart');

        return back()->with('success', 'Checkout berhasil! Pesanan ' . $orderNumber . ' telah dibuat.');
    }
}