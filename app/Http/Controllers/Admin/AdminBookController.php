<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class AdminBookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();
        if ($request->filled('q')) {
            $query->where(fn($q) => $q
                ->where('title', 'like', "%{$request->q}%")
                ->orWhere('author', 'like', "%{$request->q}%"));
        }
        if ($request->filled('genre')) $query->where('genre', $request->genre);

        $books  = $query->latest()->paginate(15);
        $genres = Book::distinct()->pluck('genre');
        return view('admin.books.index', compact('books', 'genres'));
    }

    public function create()
    {
        return view('admin.books.form', ['book' => new Book()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'          => 'required',
            'author'         => 'required',
            'genre'          => 'required',
            'price'          => 'required|integer',
            'original_price' => 'nullable|integer',
            'description'    => 'nullable',
            'cover_color'    => 'nullable',
            'stock'          => 'required|integer',
            'rating'         => 'nullable|numeric',
        ]);
        Book::create($data);
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Book $book)
    {
        return view('admin.books.form', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title'          => 'required',
            'author'         => 'required',
            'genre'          => 'required',
            'price'          => 'required|integer',
            'original_price' => 'nullable|integer',
            'description'    => 'nullable',
            'cover_color'    => 'nullable',
            'stock'          => 'required|integer',
            'rating'         => 'nullable|numeric',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $book->update($data);
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return back()->with('success', 'Buku dihapus.');
    }
}