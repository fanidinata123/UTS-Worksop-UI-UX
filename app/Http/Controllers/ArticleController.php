<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::published();
        if ($request->filled('category') && $request->category !== 'Semua') {
            $query->where('category', $request->category);
        }
        $articles   = $query->latest()->paginate(9)->withQueryString();
        $categories = Article::published()->distinct()->pluck('category');
        return view('articles.index', compact('articles', 'categories'));
    }

    public function show(Article $article)
    {
        $related = Article::published()
            ->where('id', '!=', $article->id)
            ->where('category', $article->category)
            ->take(4)->get();
        return view('articles.show', compact('article', 'related'));
    }
}