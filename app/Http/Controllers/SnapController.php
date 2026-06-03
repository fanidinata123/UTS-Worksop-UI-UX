<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SnapController extends Controller
{
    public function getToken(Request $request)
    {
        $request->validate([
            'shipping_name'     => 'required',
            'shipping_phone'    => 'required',
            'shipping_address'  => 'required',
            'shipping_city'     => 'required',
            'shipping_province' => 'required',
            'shipping_postal'   => 'required',
            'shipping_method'   => 'required',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return response()->json(['message' => 'Keranjang kosong'], 422);
        }

        $shippingCost = match ($request->shipping_method) {
            'JNE Express' => 15000,
            'SiCepat'     => 10000,
            default       => 0,
        };

        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);
        $total    = $subtotal + $shippingCost;

        // Simpan order ke database
        $order = Order::create([
            'order_number'      => 'NVL-' . strtoupper(Str::random(8)),
            'user_id'           => auth()->id(),
            'total_price'       => $total,
            'status'            => 'pending',
            'shipping_name'     => $request->shipping_name,
            'shipping_phone'    => $request->shipping_phone,
            'shipping_address'  => $request->shipping_address,
            'shipping_city'     => $request->shipping_city,
            'shipping_province' => $request->shipping_province,
            'shipping_postal'   => $request->shipping_postal,
            'shipping_method'   => $request->shipping_method,
            'payment_method'    => 'Midtrans',
            'shipping_cost'     => $shippingCost,
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id'    => $order->id,
                'book_id'     => $item['id'],
                'book_title'  => $item['title'],
                'book_author' => $item['author'],
                'price'       => $item['price'],
                'quantity'    => $item['qty'],
                'subtotal'    => $item['price'] * $item['qty'],
            ]);
            Book::where('id', $item['id'])->increment('sold', $item['qty']);
        }

        session()->forget('cart');

        // Konfigurasi Midtrans
        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;

        $items = collect($cart)->map(fn($item) => [
            'id'       => $item['id'],
            'price'    => $item['price'],
            'quantity' => $item['qty'],
            'name'     => Str::limit($item['title'], 50),
        ])->values()->toArray();

        if ($shippingCost > 0) {
            $items[] = [
                'id'       => 'SHIPPING',
                'price'    => $shippingCost,
                'quantity' => 1,
                'name'     => $request->shipping_method,
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id'     => $order->order_number,
                'gross_amount' => $total,
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email'      => auth()->user()->email,
                'phone'      => $request->shipping_phone,
            ],
            'item_details' => $items,
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            return response()->json([
                'snap_token'   => $snapToken,
                'order_number' => $order->order_number,
            ]);
        } catch (\Exception $e) {
            $order->delete();
            return response()->json(['message' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }

    // Dipanggil dari frontend setelah onSuccess Midtrans Snap
    public function updateStatus(Request $request)
    {
        $order = Order::where('order_number', $request->order_number)
                      ->where('user_id', auth()->id())
                      ->first();

        if (!$order) {
            return response()->json(['message' => 'Order tidak ditemukan'], 404);
        }

        $order->status = 'proses';
        $order->save();

        return response()->json(['message' => 'OK']);
    }

    public function notification(Request $request)
    {
        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');

        $notif  = new \Midtrans\Notification();
        $status = $notif->transaction_status;
        $fraud  = $notif->fraud_status;
        $order  = Order::where('order_number', $notif->order_id)->first();

        if (!$order) return response('Not found', 404);

        $order->status = match (true) {
            $status === 'capture' && $fraud === 'accept'  => 'proses',
            $status === 'settlement'                      => 'proses',
            in_array($status, ['cancel', 'deny', 'expire']) => 'dibatalkan',
            default                                       => 'pending',
        };

        $order->save();
        return response('OK', 200);
    }
}