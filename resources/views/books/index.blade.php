@extends('layouts.app')
@section('title','Katalog Buku')
@section('styles')
<style>
.katalog-layout { display:grid; grid-template-columns:240px 1fr; gap:28px; padding:32px 5%; }
.filter-box { background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:18px; margin-bottom:14px; }
.filter-title { font-size:0.75rem; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:var(--ink); margin-bottom:12px; }
.filter-item { display:flex; align-items:center; gap:8px; margin-bottom:9px; }
.filter-item input[type=checkbox] { accent-color:var(--rose-deep); width:15px; height:15px; }
.filter-item label { font-size:0.85rem; color:var(--ink-soft); cursor:pointer; }
.filter-item label:hover { color:var(--rose-deep); }
.search-bar { display:flex; align-items:center; gap:10px; background:white; border:1.5px solid var(--rose-light); border-radius:20px; padding:8px 16px; margin-bottom:20px; }
.search-bar input { flex:1; border:none; outline:none; font-size:0.875rem; font-family:var(--font-body); color:var(--ink); background:transparent; }
@media (max-width:768px) { .katalog-layout { grid-template-columns:1fr; } .filter-sidebar { display:none; } }
</style>
@endsection
@section('content')
<div style="background:white; border-bottom:1px solid var(--rose-light); padding:24px 5%;">
  <div style="display:flex; align-items:center; gap:8px; font-size:0.8rem; color:var(--ink-muted); margin-bottom:8px;">
    <a href="{{ route('home') }}" style="color:var(--ink-muted);">Beranda</a>
    <i class="ti ti-chevron-right" style="font-size:0.72rem;"></i>
    <span style="color:var(--rose-deep);">Katalog</span>
  </div>
  <h1 style="font-size:1.8rem; margin-bottom:4px;">Katalog Buku</h1>
  <p style="color:var(--ink-muted);">Temukan buku favoritmu dari ribuan koleksi</p>
</div>

<div class="katalog-layout">
  <aside class="filter-sidebar" style="position:sticky; top:88px; height:fit-content;">
    <form method="GET" action="{{ route('books.index') }}" id="filter-form">
      <div class="filter-box">
        <p class="filter-title">Genre</p>
        @foreach($genres as $genre)
        <div class="filter-item">
          <input type="checkbox" name="genre" value="{{ $genre }}" id="g{{ $loop->index }}"
            {{ request('genre') == $genre ? 'checked' : '' }}
            onchange="document.getElementById('filter-form').submit()">
          <label for="g{{ $loop->index }}">{{ $genre }}</label>
        </div>
        @endforeach
      </div>
      <div class="filter-box">
        <p class="filter-title">Harga (Rp)</p>
        <div style="display:flex; gap:8px; align-items:center;">
          <input type="number" name="min" class="form-control" value="{{ request('min') }}" placeholder="Min" style="font-size:0.8rem; padding:7px 10px;">
          <span style="color:var(--ink-muted);">—</span>
          <input type="number" name="max" class="form-control" value="{{ request('max') }}" placeholder="Max" style="font-size:0.8rem; padding:7px 10px;">
        </div>
      </div>
      <div class="filter-box">
        <p class="filter-title">Promo</p>
        <div class="filter-item">
          <input type="checkbox" name="diskon" value="1" id="diskon"
            {{ request('diskon') ? 'checked' : '' }}
            onchange="document.getElementById('filter-form').submit()">
          <label for="diskon">Ada Diskon</label>
        </div>
      </div>
      <button type="submit" class="btn btn-rose btn-full btn-sm">Terapkan Filter</button>
      <a href="{{ route('books.index') }}" class="btn btn-outline btn-full btn-sm" style="margin-top:8px;">Reset</a>
    </form>
  </aside>

  <div>
    <form method="GET" action="{{ route('books.index') }}">
      <div class="search-bar">
        <i class="ti ti-search" style="color:var(--ink-muted);"></i>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau penulis..." onchange="this.form.submit()">
      </div>
      <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
        <p style="font-size:0.85rem; color:var(--ink-muted);">Menampilkan <strong>{{ $books->total() }}</strong> buku</p>
        <select name="sort" class="form-control" style="width:auto; padding:7px 14px; border-radius:20px;" onchange="this.form.submit()">
          <option value="default" {{ request('sort')=='default'?'selected':'' }}>Terlaris</option>
          <option value="price-asc"  {{ request('sort')=='price-asc'?'selected':'' }}>Harga Termurah</option>
          <option value="price-desc" {{ request('sort')=='price-desc'?'selected':'' }}>Harga Termahal</option>
          <option value="rating"     {{ request('sort')=='rating'?'selected':'' }}>Rating Tertinggi</option>
        </select>
      </div>
    </form>

    <div class="books-grid">
      @forelse($books as $book)
      <a href="{{ route('books.show', $book) }}" class="card book-card">
        <div class="book-cover-placeholder" style="background:{{ $book->cover_color }}; padding:0; overflow:hidden; position:relative;">
          <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" @if(!$book->cover_image_url) style="display:none" @endif
               style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0;"
               onerror="this.style.display='none'; this.parentElement.querySelector('div').style.opacity='1'">
          <div style="position:relative; z-index:1; display:flex; flex-direction:column; align-items:center; justify-content:center; width:100%; height:100%; gap:8px;">
            <i class="ti ti-book" style="font-size:1.8rem; opacity:0.5;"></i>
            <span>{{ Str::limit($book->title, 25) }}</span>
          </div>
        </div>
        <div class="book-info">
          <p class="book-genre">{{ $book->genre }}</p>
          <p class="book-title">{{ $book->title }}</p>
          <p class="book-author">{{ $book->author }}</p>
          <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
            <span class="book-price">Rp {{ number_format($book->price,0,',','.') }}</span>
            @if($book->original_price)
              <span class="book-price-old">Rp {{ number_format($book->original_price,0,',','.') }}</span>
              <span class="badge badge-rose">{{ $book->discount }}%</span>
            @endif
          </div>
        </div>
      </a>
      @empty
      <div style="grid-column:1/-1; text-align:center; padding:60px 0; color:var(--ink-muted);">
        <i class="ti ti-books" style="font-size:2.5rem; display:block; margin-bottom:12px; color:var(--rose-light);"></i>
        Tidak ada buku yang sesuai pencarian.
      </div>
      @endforelse
    </div>
    @if($books->hasPages())
    <div class="pagination" style="margin-top:32px;">
      @if($books->onFirstPage())
        <span style="padding:7px 14px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-muted); font-size:0.82rem; opacity:0.5; cursor:not-allowed;">&larr; Prev</span>
      @else
        <a href="{{ $books->withQueryString()->previousPageUrl() }}" style="padding:7px 14px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-soft); font-size:0.82rem; background:white;">&larr; Prev</a>
      @endif
      @foreach($books->withQueryString()->getUrlRange(1, $books->lastPage()) as $page => $url)
        @if($page == $books->currentPage())
          <span style="padding:7px 14px; border-radius:20px; background:var(--rose-deep); color:white; font-size:0.82rem; font-weight:600; min-width:36px; text-align:center;">{{ $page }}</span>
        @else
          <a href="{{ $url }}" style="padding:7px 14px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-soft); font-size:0.82rem; background:white; min-width:36px; text-align:center;">{{ $page }}</a>
        @endif
      @endforeach
      @if($books->hasMorePages())
        <a href="{{ $books->withQueryString()->nextPageUrl() }}" style="padding:7px 14px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-soft); font-size:0.82rem; background:white;">Next &rarr;</a>
      @else
        <span style="padding:7px 14px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-muted); font-size:0.82rem; opacity:0.5; cursor:not-allowed;">Next &rarr;</span>
      @endif
    </div>
    @endif
  </div>
</div>
@endsection