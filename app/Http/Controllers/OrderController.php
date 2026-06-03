<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }
        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);
        return view('orders.checkout', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        // Pesanan dibuat via SnapController::getToken()
        return redirect()->route('order.history');
    }

    public function history()
    {
        $orders = Order::where('user_id', auth()->id())
                       ->with('items')
                       ->latest()
                       ->get();
        return view('orders.history', compact('orders'));
    }

    public function cancel(Order $order)
    {
        // Pastikan hanya pemilik order yang bisa batalkan
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Hanya order berstatus pending yang bisa dibatalkan
        if ($order->status !== 'pending') {
            return redirect()->route('order.history')
                             ->with('success', 'Pesanan ini tidak dapat dibatalkan.');
        }

        $order->status = 'dibatalkan';
        $order->save();

        return redirect()->route('order.history')
                         ->with('success', 'Pesanan #' . $order->order_number . ' berhasil dibatalkan.');
    }
}