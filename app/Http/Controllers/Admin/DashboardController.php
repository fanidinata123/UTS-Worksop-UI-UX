<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Article;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue  = Order::where('status', 'selesai')->sum('total_price');
        $totalOrders   = Order::count();
        $totalBooks    = Book::count();
        $totalUsers    = User::where('role', 'user')->count();
        $recentOrders  = Order::with(['user', 'items'])->latest()->take(5)->get();
        $pendingOrders = Order::where('status', 'pending')->count();
        $salesByGenre  = OrderItem::join('books', 'books.id', '=', 'order_items.book_id')
                         ->selectRaw('books.genre, SUM(order_items.quantity) as total')
                         ->groupBy('books.genre')
                         ->orderByDesc('total')
                         ->get();
        $topBooks      = Book::orderByDesc('sold')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalRevenue', 'totalOrders', 'totalBooks', 'totalUsers',
            'recentOrders', 'pendingOrders', 'salesByGenre', 'topBooks'
        ));
    }
}