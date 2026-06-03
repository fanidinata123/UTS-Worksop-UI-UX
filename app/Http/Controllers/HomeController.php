<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Article;

class HomeController extends Controller
{
    public function index()
    {
        $featuredBooks  = Book::active()->orderBy('sold', 'desc')->take(8)->get();
        $latestArticles = Article::published()->latest()->take(3)->get();
        return view('home', compact('featuredBooks', 'latestArticles'));
    }
}