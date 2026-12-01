<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Menampilkan semua pesanan dari seluruh user (Khusus Admin)
     */
    public function index()
    {
        $orders = Order::with(['book', 'user'])->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail pesanan (Khusus Admin)
     */
    public function show(Order $order)
    {
        $order->load(['book', 'user']);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Mengubah status pesanan (Khusus Admin)
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => ['required', 'in:pending,paid,completed,cancelled'],
        ]);

        // Jika admin membatalkan pesanan yang sebelumnya belum cancel, kembalikan stok
        if ($request->status === 'cancelled' && $order->status !== 'cancelled') {
            $order->book->increment('stock', $order->quantity);
        }

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Status pesanan diperbarui menjadi: ' . strtoupper($request->status));
    }
}
