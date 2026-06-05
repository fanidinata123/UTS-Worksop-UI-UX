<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->paginate(15);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.form', ['article' => new Article()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required',
            'category'    => 'required',
            'excerpt'     => 'required',
            'content'     => 'required',
            'cover_color' => 'nullable',
            'cover_url'   => 'nullable|url',
            'cover_file'  => 'nullable|image|max:2048',
            'author'      => 'nullable',
        ]);

        $data['cover_image'] = $this->handleCoverImage($request, null);
        unset($data['cover_url'], $data['cover_file']);

        Article::create($data);
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan!');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.form', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $data = $request->validate([
            'title'       => 'required',
            'category'    => 'required',
            'excerpt'     => 'required',
            'content'     => 'required',
            'cover_color' => 'nullable',
            'cover_url'   => 'nullable|url',
            'cover_file'  => 'nullable|image|max:2048',
            'author'      => 'nullable',
        ]);

        $newCover = $this->handleCoverImage($request, $article->cover_image);
        if ($newCover !== null) {
            $data['cover_image'] = $newCover;
        }
        unset($data['cover_url'], $data['cover_file']);

        $data['is_published'] = $request->boolean('is_published');
        $article->update($data);
        return redirect()->route('admin.articles.index')->with('success', 'Artikel diperbarui!');
    }

    public function destroy(Article $article)
    {
        if ($article->cover_image && !str_starts_with($article->cover_image, 'http')) {
            Storage::disk('public')->delete($article->cover_image);
        }
        $article->delete();
        return back()->with('success', 'Artikel dihapus.');
    }

    private function handleCoverImage(Request $request, ?string $existing): ?string
    {
        if ($request->hasFile('cover_file')) {
            if ($existing && !str_starts_with($existing, 'http')) {
                Storage::disk('public')->delete($existing);
            }
            return $request->file('cover_file')->store('articles', 'public');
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