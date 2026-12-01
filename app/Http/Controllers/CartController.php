<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $items = CartItem::with('book')->where('user_id', Auth::id())->get();
        return view('cart.index', compact('items'));
    }

    public function store(Request $request, Book $book)
    {
        $qty = max(1, (int) $request->input('quantity', 1));

        DB::transaction(function () use ($book, $qty) {
            $existing = CartItem::where('user_id', Auth::id())
                ->where('book_id', $book->id)->first();

            if ($existing) {
                $diff = $qty - $existing->quantity;
                if ($diff > 0) {
                    $book->decrement('stock', $diff);
                } elseif ($diff < 0) {
                    $book->increment('stock', -$diff);
                }
                $existing->update(['quantity' => $qty]);
            } else {
                $book->decrement('stock', $qty);
                CartItem::create([
                    'user_id' => Auth::id(),
                    'book_id' => $book->id,
                    'quantity' => $qty,
                ]);
            }
        });

        return redirect()->route('cart.index')->with('success', 'Ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $item)
    {
        $newQty = max(1, (int) $request->quantity);
        $diff = $newQty - $item->quantity;

        DB::transaction(function () use ($item, $diff, $newQty) {
            if ($diff > 0) {
                $item->book->decrement('stock', $diff);
            } elseif ($diff < 0) {
                $item->book->increment('stock', -$diff);
            }
            $item->update(['quantity' => $newQty]);
        });

        return back();
    }

    public function destroy(CartItem $item)
    {
        DB::transaction(function () use ($item) {
            $item->book->increment('stock', $item->quantity);
            $item->delete();
        });

        return back();
    }
}
