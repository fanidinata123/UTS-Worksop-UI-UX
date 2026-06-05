<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'detail'         => 'nullable', // ← tambah
            'cover_color'    => 'nullable',
            'cover_url'      => 'nullable|url',
            'cover_file'     => 'nullable|image|max:2048',
            'stock'          => 'required|integer',
            'rating'         => 'nullable|numeric',
        ]);

        $data['cover_image'] = $this->handleCoverImage($request, null);
        unset($data['cover_url'], $data['cover_file']);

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
            'detail'         => 'nullable', // ← tambah
            'cover_color'    => 'nullable',
            'cover_url'      => 'nullable|url',
            'cover_file'     => 'nullable|image|max:2048',
            'stock'          => 'required|integer',
            'rating'         => 'nullable|numeric',
        ]);

        $newCover = $this->handleCoverImage($request, $book->cover_image);
        if ($newCover !== null) {
            $data['cover_image'] = $newCover;
        }
        unset($data['cover_url'], $data['cover_file']);

        $data['is_active'] = $request->boolean('is_active');

        \Illuminate\Support\Facades\Cache::forget('book_cover_' . $book->id);

        $book->update($data);
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Book $book)
    {
        if ($book->cover_image && !str_starts_with($book->cover_image, 'http')) {
            Storage::disk('public')->delete($book->cover_image);
        }
        $book->delete();
        return back()->with('success', 'Buku dihapus.');
    }

    private function handleCoverImage(Request $request, ?string $existing): ?string
    {
        if ($request->hasFile('cover_file')) {
            if ($existing && !str_starts_with($existing, 'http')) {
                Storage::disk('public')->delete($existing);
            }
            return $request->file('cover_file')->store('covers', 'public');
        }
        if ($request->filled('cover_url')) {
            if ($existing && !str_starts_with($existing, 'http')) {
                Storage::disk('public')->delete($existing);
            }
            return $request->cover_url;
        }
        return null;
    }
}