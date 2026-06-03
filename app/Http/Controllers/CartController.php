<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function getCart()
    {
        return session()->get('cart', []);
    }

    private function saveCart($cart)
    {
        session()->put('cart', $cart);
    }

    public function index()
    {
        $cart  = $this->getCart();
        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $book = Book::findOrFail($request->book_id);
        $cart = $this->getCart();
        $qty  = max(1, (int) $request->get('qty', 1));

        if (isset($cart[$book->id])) {
            $cart[$book->id]['qty'] += $qty;
        } else {
            $cart[$book->id] = [
                'id'     => $book->id,
                'title'  => $book->title,
                'author' => $book->author,
                'price'  => $book->price,
                'cover'  => $book->cover_color,
                'qty'    => $qty,
            ];
        }
        $this->saveCart($cart);
        return back()->with('success', "\"{$book->title}\" ditambahkan ke keranjang!");
    }

    public function update(Request $request, $id)
    {
        $cart = $this->getCart();
        if (isset($cart[$id])) {
            $cart[$id]['qty'] = max(1, (int) $request->qty);
            $this->saveCart($cart);
        }
        return back();
    }

    public function remove($id)
    {
        $cart = $this->getCart();
        unset($cart[$id]);
        $this->saveCart($cart);
        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}