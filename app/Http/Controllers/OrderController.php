<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Menampilkan halaman checkout untuk buku tertentu
    public function checkout(Book $book)
    {
        $user = Auth::user();

        if ($user->is_admin) {
            abort(403, 'Admin tidak dapat membeli buku.');
        }

        if ($book->stock < 1) {
            return redirect()->route('books.show', $book)
                ->with('error', 'Stok buku habis.');
        }

        return view('checkout.index', compact('book'));
    }

    // Menyimpan pesanan baru
    public function store(Request $request, Book $book)
    {
        $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:' . max(1, $book->stock)
            ],
            'payment_method' => [
                'required',
                'string',
                'in:COD,BCA,BNI,BRI,MANDIRI,SeaBank,CIMB,NeoBank,AlloBank,Danamon,OCBC,Gopay,OVO,Dana'
            ],
        ], [
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.min' => 'Minimal 1 buku.',
            'quantity.max' => 'Melebihi stok tersedia.',
            'payment_method.required' => 'Pilih metode pembayaran.',
        ]);

        if ($book->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        // Proses pembuatan order dan potong stok
        $order = DB::transaction(function () use ($book, $request) {

            $total = $book->price * $request->quantity;

            $order = Order::create([
                'user_id' => Auth::id(),
                'book_id' => $book->id,
                'quantity' => $request->quantity,
                'total_price' => $total,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
            ]);

            // Jika stok belum direservasi via keranjang, potong stok
            $cartItem = \App\Models\CartItem::where('user_id', Auth::id())
                ->where('book_id', $book->id)->first();

            if ($cartItem) {
                // hapus dari keranjang (stok sudah dipotong saat masuk keranjang)
                $cartItem->delete();
            } else {
                $book->decrement('stock', $request->quantity);
            }

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran sesuai metode yang dipilih.');
    }

    // Menampilkan detail pesanan user
    public function show(Order $order)
    {
        $user = Auth::user();

        // User hanya bisa melihat pesanannya sendiri
        abort_unless(
            $order->user_id == Auth::id() || $user->is_admin,
            403
        );

        $order->load('book', 'user');

        return view('orders.show', compact('order'));
    }

    // Menampilkan daftar pesanan user
    public function index()
    {
        $orders = Order::with('book')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    // Membatalkan pesanan (hanya jika status masih pending)
    public function cancel(Order $order)
    {
        abort_unless($order->user_id == Auth::id(), 403);

        if ($order->status !== 'pending') {
            return back()->with(
                'error',
                'Pesanan tidak dapat dibatalkan karena sudah diproses.'
            );
        }

        // Kembalikan stok buku
        DB::transaction(function () use ($order) {

            $order->book->increment('stock', $order->quantity);

            $order->update([
                'status' => 'cancelled'
            ]);
        });

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
