<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(Request $request, int $book_id)
    {
        // Validasi input rating
        $request->validate([
            'rating' => 'required|numeric|between:0.5,5',
            'ulasan' => 'nullable|string|max:1000',
            'order_id' => 'required|exists:orders,id'
        ]);

        $order = Order::findOrFail($request->order_id);

        // Pastikan pesanan milik user yang sedang login
        if ($order->user_id != Auth::id()) {
            return back()->with(
                'error',
                'Anda tidak berhak memberi rating pada pesanan ini.'
            );
        }

        // Pastikan status pesanan valid
        if (!in_array($order->status, ['paid', 'completed'])) {
            return back()->with(
                'error',
                'Anda hanya bisa memberi rating jika pesanan sudah dibayar atau selesai.'
            );
        }

        // Pastikan buku sesuai dengan pesanan
        if ($order->book_id != $book_id) {
            return back()->with(
                'error',
                'Buku tidak sesuai dengan pesanan.'
            );
        }

        // Simpan rating desimal
        Review::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'order_id' => $order->id
            ],
            [
                'book_id' => $book_id,
                'rating' => round((float) $request->rating, 1),
                'ulasan' => $request->ulasan
            ]
        );

        return back()->with(
            'success',
            'Terima kasih! Rating dan ulasan Anda berhasil disimpan.'
        );
    }
}
