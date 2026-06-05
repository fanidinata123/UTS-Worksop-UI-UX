@extends('layouts.app')
@section('title','Beranda')
@section('styles')
<style>
.hero{min-height:88vh;display:flex;align-items:center;padding:80px 5% 60px;position:relative;overflow:hidden;}
.hero::before{content:'';position:absolute;width:600px;height:600px;border-radius:50%;background:var(--rose-light);opacity:0.6;right:-200px;top:-150px;z-index:0;}
.hero::after{content:'';position:absolute;width:280px;height:280px;border-radius:50%;background:var(--sky-light);opacity:0.8;left:8%;bottom:-80px;z-index:0;}
.hero-content{flex:1;max-width:560px;position:relative;z-index:1;}
.hero-label{display:inline-flex;align-items:center;gap:8px;font-size:0.75rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:var(--rose-deep);background:var(--rose-light);padding:6px 14px;border-radius:20px;margin-bottom:20px;}
.hero h1{margin-bottom:20px;}
.hero h1 em{font-style:italic;color:var(--rose-deep);}
.hero p.lead{font-size:1rem;color:var(--ink-muted);margin-bottom:32px;max-width:440px;line-height:1.7;}
.hero-actions{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:48px;}
.hero-stats{display:flex;gap:28px;}
.stat-num{font-family:var(--font-head);font-size:1.6rem;font-weight:600;color:var(--ink);}
.stat-lbl{font-size:0.75rem;color:var(--ink-muted);}
.hero-visual{flex:1;display:flex;justify-content:center;align-items:flex-end;gap:14px;position:relative;z-index:1;padding-top:40px;}
.hero-book{border-radius:6px 14px 14px 6px;box-shadow:4px 8px 32px rgba(0,0,0,0.12);border-left:5px solid rgba(255,255,255,0.2);display:flex;align-items:flex-end;justify-content:center;padding-bottom:16px;font-family:var(--font-head);font-size:0.68rem;color:rgba(255,255,255,0.8);text-align:center;writing-mode:vertical-rl;letter-spacing:0.05em;cursor:pointer;transition:var(--transition);}
.hero-book:hover{transform:translateY(-8px);}
.genre-bar{background:white;border-top:1px solid var(--rose-light);border-bottom:1px solid var(--rose-light);padding:20px 5%;display:flex;gap:10px;flex-wrap:wrap;align-items:center;}
.genre-pill{padding:7px 18px;border-radius:20px;font-size:0.8rem;font-weight:500;border:1.5px solid var(--rose-light);background:white;color:var(--ink-soft);text-decoration:none;transition:var(--transition);}
.genre-pill:hover{background:var(--rose-deep);border-color:var(--rose-deep);color:white;}
.promo-banner{margin:0 5% 48px;background:var(--ink);border-radius:var(--radius-lg);padding:32px 44px;display:flex;align-items:center;justify-content:space-between;gap:24px;overflow:hidden;position:relative;}
.promo-banner::before{content:'';position:absolute;width:280px;height:280px;border-radius:50%;background:rgba(240,160,191,0.08);right:-70px;top:-70px;}
.promo-badge{font-size:3rem;font-family:var(--font-head);color:var(--rose);font-weight:600;}
</style>
@endsection
@section('content')
<section class="hero">
  <div class="hero-content">
    <div class="hero-label"><i class="ti ti-sparkles"></i> Toko Buku & Novel Online</div>
    <h1>Setiap buku adalah<br>pintu menuju <em>dunia baru</em></h1>
    <p class="lead">Temukan novel, fiksi, non-fiksi, dan buku lokal pilihan terbaik. Dikirim langsung ke pintumu.</p>
    <div class="hero-actions">
      <a href="{{ route('books.index') }}" class="btn btn-primary"><i class="ti ti-books"></i> Jelajahi Katalog</a>
      <a href="{{ route('articles.index') }}" class="btn btn-outline"><i class="ti ti-article"></i> Baca Artikel</a>
    </div>
    <div class="hero-stats">
      <div><div class="stat-num">2.400+</div><div class="stat-lbl">Judul Buku</div></div>
      <div><div class="stat-num">18.000+</div><div class="stat-lbl">Pembaca Puas</div></div>
      <div><div class="stat-num">4.8★</div><div class="stat-lbl">Rating</div></div>
    </div>
  </div>
  <div class="hero-visual">
    @foreach([['#C06888','Novel',200,0],['#7AADCC','Sastra',260,18],['#9A8ABB','Self-Help',180,0],['#E8A0B8','Roman',230,10]] as [$color,$label,$h,$mb])
    <a href="{{ route('books.index', ['genre'=>$label]) }}" class="hero-book"
       style="width:70px;height:{{ $h }}px;background:{{ $color }};margin-bottom:{{ $mb }}px;">{{ $label }}</a>
    @endforeach
  </div>
</section>

<div class="genre-bar">
  <span style="font-size:0.8rem;color:var(--ink-muted);font-weight:500;margin-right:6px;">Genre:</span>
  @foreach(['Novel','Sastra','Self-Help','Roman','Finansial','Sains'] as $g)
    <a href="{{ route('books.index', ['genre'=>$g]) }}" class="genre-pill">{{ $g }}</a>
  @endforeach
</div>

<section class="section">
  <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:32px;flex-wrap:wrap;gap:12px;">
    <div><p class="section-label">Pilihan Terbaik</p><h2>Buku Populer</h2></div>
    <a href="{{ route('books.index') }}" class="btn btn-outline btn-sm">Lihat Semua <i class="ti ti-arrow-right"></i></a>
  </div>
  <div class="books-grid">
    @foreach($featuredBooks as $book)
    <a href="{{ route('books.show', $book) }}" class="card book-card">
      {{-- Cover dengan gambar real --}}
      <div class="book-cover-placeholder" style="background:{{ $book->cover_color }}; padding:0; overflow:hidden; position:relative;">
        <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}"
             style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0; display:block;"
             onerror="this.style.display='none'">
        <div style="position:relative; z-index:1; display:flex; flex-direction:column; align-items:center; justify-content:center; width:100%; height:100%; gap:8px;">
          <i class="ti ti-book" style="font-size:1.8rem;opacity:0.4;"></i>
          <span>{{ Str::limit($book->title, 25) }}</span>
        </div>
      </div>
      <div class="book-info">
        <p class="book-genre">{{ $book->genre }}</p>
        <p class="book-title">{{ $book->title }}</p>
        <p class="book-author">{{ $book->author }}</p>
        <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
          <span class="book-price">Rp {{ number_format($book->price,0,',','.') }}</span>
          @if($book->original_price)
            <span class="book-price-old">Rp {{ number_format($book->original_price,0,',','.') }}</span>
            <span class="badge badge-rose">{{ $book->discount }}%</span>
          @endif
        </div>
      </div>
    </a>
    @endforeach
  </div>
</section>

<div class="promo-banner">
  <div style="position:relative;z-index:1;">
    <h2 style="color:white;margin-bottom:8px;">Diskon Spesial Akhir Bulan</h2>
    <p style="color:rgba(255,255,255,0.6);">Hemat hingga 30% untuk buku pilihan.</p>
    <a href="{{ route('books.index', ['diskon'=>1]) }}" class="btn btn-rose" style="margin-top:16px;"><i class="ti ti-tag"></i> Cek Promo</a>
  </div>
  <div class="promo-badge" style="position:relative;z-index:1;">30%</div>
</div>

<section class="section" style="background:white;">
  <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:32px;flex-wrap:wrap;gap:12px;">
    <div><p class="section-label">Blog Kami</p><h2>Artikel Terbaru</h2></div>
    <a href="{{ route('articles.index') }}" class="btn btn-outline btn-sm">Semua Artikel <i class="ti ti-arrow-right"></i></a>
  </div>
  <div class="articles-grid">
    @foreach($latestArticles as $article)
    <a href="{{ route('articles.show', $article) }}" class="card" style="text-decoration:none;">
      <div style="height:170px;background:{{ $article->cover_color }};position:relative;overflow:hidden;">
        <img src="{{ $article->cover_image_url }}" alt="{{ $article->title }}"
             style="width:100%;height:100%;object-fit:cover;display:block;"
             onerror="this.style.display='none'">
      </div>
      <div style="padding:18px;">
        <span class="badge badge-sky" style="margin-bottom:10px;">{{ $article->category }}</span>
        <h3 style="font-size:1rem;margin-bottom:8px;line-height:1.4;color:var(--ink);">{{ $article->title }}</h3>
        <p style="font-size:0.82rem;color:var(--ink-muted);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $article->excerpt }}</p>
        <p style="font-size:0.75rem;color:var(--ink-muted);margin-top:10px;"><i class="ti ti-calendar"></i> {{ $article->created_at->format('d M Y') }}</p>
      </div>
    </a>
    @endforeach
  </div>
</section>
@endsection