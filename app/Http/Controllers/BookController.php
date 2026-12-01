<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        // 1. Filter Pencarian (Judul, Penulis, ISBN)
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        // 2. Filter Kategori (Genre)
        if ($request->filled('genre') && $request->genre !== 'Semua') {
            $query->where('genre', $request->genre);
        }

        // 3. Filter Ketersediaan Stok
        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'available') {
                $query->where('stock', '>', 0);
            } elseif ($request->stock_status === 'empty') {
                $query->where('stock', 0);
            }
        }

        $query->latest();
        $books = $query->withCount('reviews')->withAvg('reviews', 'rating')->paginate(12)->withQueryString();

        // Ambil daftar kategori dari DATABASE
        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'categories'));
    }

    public function show(Book $book)
    {
        // Load relasi reviews beserta user-nya
        $book->load(['reviews.user']);

        $related = Book::where('genre', $book->genre)
            ->where('id', '!=', $book->id)
            ->latest()
            ->limit(4)
            ->get();

        return view('books.show', compact('book', 'related'));
    }
}
