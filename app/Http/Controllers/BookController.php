<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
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
        if ($request->filled('genre'))  $query->where('genre', $request->genre);
        if ($request->filled('min'))    $query->where('price', '>=', $request->min);
        if ($request->filled('max'))    $query->where('price', '<=', $request->max);
        if ($request->filled('diskon')) $query->whereNotNull('original_price');

        $query->orderBy(match($request->sort) {
            'price-asc'  => 'price',
            'price-desc' => 'price',
            'rating'     => 'rating',
            default      => 'sold',
        }, match($request->sort) {
            'price-asc' => 'asc',
            default     => 'desc',
        });

        $books  = $query->paginate(12);
        $genres = Book::active()->distinct()->pluck('genre');
        return view('books.index', compact('books', 'genres'));
    }

    public function show(Book $book)
    {
        $related = Book::active()
            ->where('genre', $book->genre)
            ->where('id', '!=', $book->id)
            ->limit(5)->get();

        $reviews = $book->reviews()->latest()->get();

        return view('books.show', compact('book', 'related', 'reviews'));
    }

    public function review(Request $request, Book $book)
    {
        $request->validate([
            'reviewer_name' => 'required',
            'rating'        => 'required|integer|min:1|max:5',
            'comment'       => 'required|min:5',
        ]);

        Review::create([
            'book_id'       => $book->id,
            'user_id'       => auth()->id(),
            'reviewer_name' => $request->reviewer_name,
            'rating'        => $request->rating,
            'comment'       => $request->comment,
        ]);

        // Update rata-rata rating buku
        $avgRating = $book->reviews()->avg('rating');
        $book->update(['rating' => round($avgRating, 1)]);

        return back()->with('success', 'Ulasan berhasil dikirim!')->withFragment('tab-review');
    }
}