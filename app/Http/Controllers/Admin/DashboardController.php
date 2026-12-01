<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Message;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // ===== Statistik ringkas =====
        // Pendapatan dihitung dari order yang sudah paid atau completed
        $totalRevenue = Order::whereIn('status', ['paid', 'completed'])->sum('total_price');
        $totalOrders  = Order::count();
        $paidOrders   = Order::whereIn('status', ['paid', 'completed'])->count();
        $totalBooks   = Book::count();
        $totalUsers   = User::where('is_admin', false)->count();
        $unreadMsgs   = Message::where('sender_id', '!=', Auth::id())
            ->where('is_read', false)
            ->count();

        // ===== Chart 1: Pendapatan 7 hari terakhir =====
        $revenueDaily = Order::selectRaw('DATE(created_at) as date, SUM(total_price) as total')
            ->whereIn('status', ['paid', 'completed'])
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $revenueLabels = [];
        $revenueData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i)->toDateString();
            $revenueLabels[] = now()->subDays($i)->format('d M');
            $revenueData[]   = (int) ($revenueDaily[$d] ?? 0);
        }

        // ===== Chart 2: Distribusi status order =====
        $statusCounts = Order::select('status', DB::raw('COUNT(*) as c'))
            ->groupBy('status')->pluck('c', 'status');

        // ===== Chart 3: Top 5 buku terlaris (qty) =====
        $topBooks = Order::select('book_id', DB::raw('SUM(quantity) as qty'))
            ->whereIn('status', ['paid', 'completed'])
            ->groupBy('book_id')
            ->orderByDesc('qty')
            ->limit(5)
            ->with('book:id,title')
            ->get();

        // ===== Chart 4: Order per kategori buku =====
        $ordersByGenre = Order::join('books', 'orders.book_id', '=', 'books.id')
            ->select('books.genre', DB::raw('COUNT(*) as c'))
            ->whereIn('orders.status', ['paid', 'completed'])
            ->groupBy('books.genre')
            ->orderByDesc('c')
            ->pluck('c', 'genre');

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'paidOrders',
            'totalBooks',
            'totalUsers',
            'unreadMsgs',
            'revenueLabels',
            'revenueData',
            'statusCounts',
            'topBooks',
            'ordersByGenre'
        ));
    }
}
