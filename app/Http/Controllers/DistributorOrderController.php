<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DistributorOrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = DB::table('orders')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id_user')
            ->select(
                'orders.*',
                'users.email as customer_email'
            )
            ->orderByDesc('orders.created_at');

        if (in_array($status, ['pending', 'paid', 'shipped', 'completed', 'cancelled'], true)) {
            $query->where('orders.status', $status);
        } else {
            $status = null;
        }

        $orders = $query->get();

        $summary = [
            'total'     => DB::table('orders')->count(),
            'pending'   => DB::table('orders')->where('status', 'pending')->count(),
            'paid'      => DB::table('orders')->where('status', 'paid')->count(),
            'shipped'   => DB::table('orders')->where('status', 'shipped')->count(),
            'completed' => DB::table('orders')->where('status', 'completed')->count(),
            'cancelled' => DB::table('orders')->where('status', 'cancelled')->count(),
        ];

        return view('distributor.orders.index', compact('orders', 'summary', 'status'));
    }

    public function show($id)
    {
        $order = DB::table('orders')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id_user')
            ->where('orders.id', $id)
            ->select('orders.*', 'users.email as customer_email')
            ->first();

        abort_if(! $order, 404);

        $items = DB::table('order_details')
            ->leftJoin('products', 'order_details.product_id', '=', 'products.id_product')
            ->where('order_details.order_id', $order->id)
            ->select('order_details.*', 'products.nama_produk as product_name')
            ->get();

        return view('distributor.orders.show', compact('order', 'items'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,paid,shipped,completed,cancelled'],
        ]);

        $order = DB::table('orders')->where('id', $id)->first();
        abort_if(! $order, 404);

        DB::table('orders')
            ->where('id', $id)
            ->update([
                'status'     => $validated['status'],
                'updated_at' => now(),
            ]);

        return back()->with('status', 'Status pesanan berhasil diperbarui.');
    }

    public function apiIndex(Request $request)
    {
        $status = $request->query('status');
        $allowedStatuses = ['pending', 'paid', 'shipped', 'completed', 'cancelled'];

        $query = DB::table('orders')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id_user')
            ->select(
                'orders.*',
                'users.email as customer_email'
            )
            ->orderByDesc('orders.created_at');

        if (in_array($status, $allowedStatuses, true)) {
            $query->where('orders.status', $status);
        } else {
            $status = null;
        }

        $orders = $query->paginate(15);

        $summary = [
            'total'     => DB::table('orders')->count(),
            'pending'   => DB::table('orders')->where('status', 'pending')->count(),
            'paid'      => DB::table('orders')->where('status', 'paid')->count(),
            'shipped'   => DB::table('orders')->where('status', 'shipped')->count(),
            'completed' => DB::table('orders')->where('status', 'completed')->count(),
            'cancelled' => DB::table('orders')->where('status', 'cancelled')->count(),
        ];

        return response()->json([
            'filter_status' => $status,
            'summary'       => $summary,
            'data'          => $orders,
        ]);
    }

    public function apiShow($id)
    {
        $order = DB::table('orders')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id_user')
            ->where('orders.id', $id)
            ->select(
                'orders.*',
                'users.email as customer_email'
            )
            ->first();

        if (! $order) {
            return response()->json([
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        $items = DB::table('order_details')
            ->leftJoin('products', 'order_details.product_id', '=', 'products.id_product')
            ->where('order_details.order_id', $order->id)
            ->select(
                'order_details.*',
                'products.nama_produk'
            )
            ->get();

        return response()->json([
            'order' => $order,
            'items' => $items,
        ]);
    }

    public function apiUpdateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,paid,shipped,completed,cancelled'],
        ]);

        $order = DB::table('orders')->where('id', $id)->first();

        if (! $order) {
            return response()->json([
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        $allowedTransitions = [
            'pending'   => ['paid', 'cancelled'],
            'paid'      => ['shipped', 'cancelled'],
            'shipped'   => ['completed'],
            'completed' => [],
            'cancelled' => [],
        ];

        $nextStatus = $validated['status'];

        if ($order->status !== $nextStatus && ! in_array($nextStatus, $allowedTransitions[$order->status] ?? [], true)) {
            return response()->json([
                'message' => "Transisi status dari {$order->status} ke {$nextStatus} tidak diizinkan.",
            ], 422);
        }

        DB::table('orders')
            ->where('id', $id)
            ->update([
                'status'     => $nextStatus,
                'updated_at' => now(),
            ]);

        $updatedOrder = DB::table('orders')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id_user')
            ->where('orders.id', $id)
            ->select(
                'orders.*',
                'users.email as customer_email'
            )
            ->first();

        return response()->json([
            'message' => 'Status pesanan berhasil diperbarui.',
            'order'   => $updatedOrder,
        ]);
    }

    public function apiSummary()
    {
        $counts = DB::table('orders')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = [
            'total'     => (int) array_sum($counts->all()),
            'pending'   => (int) ($counts['pending'] ?? 0),
            'paid'      => (int) ($counts['paid'] ?? 0),
            'shipped'   => (int) ($counts['shipped'] ?? 0),
            'completed' => (int) ($counts['completed'] ?? 0),
            'cancelled' => (int) ($counts['cancelled'] ?? 0),
        ];

        $revenue = [
            'all_orders'      => (float) DB::table('orders')->sum('total_harga'),
            'active_pipeline' => (float) DB::table('orders')
                ->whereIn('status', ['pending', 'paid', 'shipped', 'completed'])
                ->sum('total_harga'),
            'completed_only'  => (float) DB::table('orders')
                ->where('status', 'completed')
                ->sum('total_harga'),
        ];

        return response()->json([
            'summary' => $summary,
            'revenue' => $revenue,
        ]);
    }
}