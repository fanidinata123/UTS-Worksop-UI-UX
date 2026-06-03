<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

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
            'author'      => 'nullable',
        ]);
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
            'author'      => 'nullable',
        ]);
        $data['is_published'] = $request->boolean('is_published');
        $article->update($data);
        return redirect()->route('admin.articles.index')->with('success', 'Artikel diperbarui!');
    }

    public function destroy(Article $article)
    {
        $article->delete();
        return back()->with('success', 'Artikel dihapus.');
    }
}