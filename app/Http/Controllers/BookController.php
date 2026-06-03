<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::active();

        if ($request->filled('q')) {
            $query->where(fn($q) => $q
                ->where('title', 'like', "%{$request->q}%")
                ->orWhere('author', 'like', "%{$request->q}%"));
        }
        if ($request->filled('genre'))   $query->where('genre', $request->genre);
        if ($request->filled('min'))     $query->where('price', '>=', $request->min);
        if ($request->filled('max'))     $query->where('price', '<=', $request->max);
        if ($request->boolean('diskon')) $query->whereNotNull('original_price');

        match ($request->get('sort', 'default')) {
            'price-asc'  => $query->orderBy('price'),
            'price-desc' => $query->orderByDesc('price'),
            'rating'     => $query->orderByDesc('rating'),
            default      => $query->orderByDesc('sold'),
        };

        $books  = $query->paginate(12)->withQueryString();
        $genres = Book::active()->distinct()->pluck('genre');
        return view('books.index', compact('books', 'genres'));
    }

    public function show(Book $book)
    {
        $related = Book::active()
            ->where('genre', $book->genre)
            ->where('id', '!=', $book->id)
            ->take(4)->get();
        return view('books.show', compact('book', 'related'));
    }
}
