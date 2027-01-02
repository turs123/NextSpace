<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function pay(string $orderNumber)
    {
        $order = DB::table('orders')->where('order_number', $orderNumber)->first();
        abort_if(!$order, 404, 'Pesanan tidak ditemukan.');

        $user = DB::table('users')->where('id_user', $order->id_user)->first();

        $orderItems = DB::table('order_details')
            ->join('products', 'order_details.id_product', '=', 'products.id_product')
            ->where('order_details.order_id', $order->id)
            ->select('order_details.*', 'products.nama_produk', 'products.brand', 'products.gambar')
            ->get();

        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_number . '-' . time(),
                'gross_amount' => (int) $order->total_harga,
            ],
            'customer_details' => [
                'first_name' => $user->nama_lengkap ?? $user->username ?? 'Customer',
                'email' => $user->email ?? 'customer@nextspace.test',
                'phone' => $order->no_hp_penerima ?? $user->no_hp ?? '081234567890',
            ],
        ];

        $response = Http::withBasicAuth(config('services.midtrans.server_key'), '')
            ->withoutVerifying()
            ->withHeaders(['Accept' => 'application/json'])
            ->post('https://app.sandbox.midtrans.com/snap/v1/transactions', $payload);

        if (!$response->successful()) {
            return redirect()->route('orders.index')
                ->with('error', 'Gagal terhubung ke Midtrans. Silakan coba lagi.');
        }

        $snapToken = $response->json('token');

        return view('payment', [
            'order' => $order,
            'orderItems' => $orderItems,
            'snapToken' => $snapToken,
            'clientKey' => config('services.midtrans.client_key'),
        ]);
    }

    public function success(string $orderNumber)
    {
        DB::table('orders')
            ->where('order_number', $orderNumber)
            ->update([
                'status' => 'paid',
                'updated_at' => now(),
            ]);

        return redirect()->route('orders.index')
            ->with('success', "Pembayaran pesanan {$orderNumber} berhasil!");
    }

    public function orders()
    {
        $userId = auth()->user()->id_user;

        $orders = DB::table('orders')
            ->where('id_user', $userId)
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($order) {
                $order->items = DB::table('order_details')
                    ->join('products', 'order_details.id_product', '=', 'products.id_product')
                    ->where('order_details.order_id', $order->id)
                    ->select('order_details.*', 'products.nama_produk', 'products.brand', 'products.gambar')
                    ->get();

                return $order;
            });

        return view('orders', compact('orders'));
    }
}