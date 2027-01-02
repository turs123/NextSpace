<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Menampilkan daftar pesanan
    public function index(Request $request)
    {
        $query = Order::with('user');

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian nomor pesanan
        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }

        $orders = $query->latest()->paginate(10);

        return view('admin.pesanan', compact('orders'));
    }

    // Menampilkan detail pesanan
    public function show(int|string $id)
    {
        $order = Order::with([
            'user',
            'details.product'
        ])->findOrFail($id);

        return view('admin.pesanan-detail', compact('order'));
    }

    // Mengubah status pesanan
    public function updateStatus(Request $request, int|string $id)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,shipped,completed,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.pesanan.show', $id)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

public function destroy($id)
{
    $order = \App\Models\Order::findOrFail($id);
    $order->delete();

    return redirect()->route('admin.pesanan.index')
        ->with('success', 'Pesanan berhasil dihapus.');
}

}
