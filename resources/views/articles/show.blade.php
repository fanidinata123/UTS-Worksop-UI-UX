@extends('layouts.app')
@section('title', $article->title)
@section('content')
<div style="background:white; border-bottom:1px solid var(--rose-light); padding:14px 5%;">
  <div style="display:flex; align-items:center; gap:8px; font-size:0.8rem; color:var(--ink-muted);">
    <a href="{{ route('home') }}" style="color:var(--ink-muted);">Beranda</a>
    <i class="ti ti-chevron-right" style="font-size:0.72rem;"></i>
    <a href="{{ route('articles.index') }}" style="color:var(--ink-muted);">Artikel</a>
    <i class="ti ti-chevron-right" style="font-size:0.72rem;"></i>
    <span style="color:var(--rose-deep);">{{ Str::limit($article->title, 40) }}</span>
  </div>
</div>

<div style="display:grid; grid-template-columns:1fr 290px; gap:36px; padding:36px 5%;">
  <div>
    <div style="height:320px; background:{{ $article->cover_color }}; border-radius:var(--radius-lg); overflow:hidden; position:relative; margin-bottom:28px;">
      <img src="{{ $article->cover_image_url }}" alt="{{ $article->title }}"
           style="width:100%; height:100%; object-fit:cover; display:block;">
    </div>
    <span class="badge badge-sky" style="margin-bottom:12px;">{{ $article->category }}</span>
    <h1 style="font-size:1.8rem; margin-bottom:12px; line-height:1.3;">{{ $article->title }}</h1>
    <div style="display:flex; gap:16px; font-size:0.8rem; color:var(--ink-muted); margin-bottom:24px; padding-bottom:20px; border-bottom:1px solid var(--rose-light);">
      <span><i class="ti ti-calendar"></i> {{ $article->created_at->format('d M Y') }}</span>
      <span><i class="ti ti-user"></i> {{ $article->author }}</span>
      <span><i class="ti ti-clock"></i> 5 menit baca</span>
    </div>
    <div style="line-height:1.9; color:var(--ink-soft); font-size:0.95rem;">
      {!! $article->content !!}
    </div>
  </div>

  <aside>
    <div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:18px; margin-bottom:14px; position:sticky; top:88px;">
      <h4 style="font-size:0.875rem; margin-bottom:14px;">Artikel Lainnya</h4>
      @foreach($related as $r)
      <a href="{{ route('articles.show', $r) }}" style="display:flex; gap:10px; padding:10px 0; border-bottom:1px solid var(--linen); text-decoration:none;">
        <div style="width:46px; height:46px; border-radius:8px; background:{{ $r->cover_color }}; flex-shrink:0; overflow:hidden; position:relative;">
              <img src="{{ $r->cover_image_url }}" alt="{{ $r->title }}" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'">
            </div>
        <div>
          <p style="font-size:0.8rem; font-weight:500; color:var(--ink); line-height:1.4; margin-bottom:2px;">{{ Str::limit($r->title, 45) }}</p>
          <p style="font-size:0.72rem; color:var(--ink-muted);">{{ $r->created_at->format('d M Y') }}</p>
        </div>
      </a>
      @endforeach
    </div>
    <div style="background:var(--ink); border-radius:var(--radius-md); padding:20px;">
      <h4 style="color:white; font-size:0.875rem; margin-bottom:8px;">Temukan Buku Favorit</h4>
      <p style="font-size:0.8rem; color:rgba(255,255,255,0.6); margin-bottom:14px;">Ribuan koleksi menunggumu</p>
      <a href="{{ route('books.index') }}" class="btn btn-rose btn-full btn-sm">Lihat Katalog</a>
    </div>
  </aside>
</div>
@endsection