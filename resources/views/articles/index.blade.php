@extends('layouts.app')
@section('title','Artikel')
@section('content')
<div style="background:white; border-bottom:1px solid var(--rose-light); padding:28px 5%;">
  <p class="section-label">Blog Novella</p>
  <h1 style="font-size:1.8rem; margin-bottom:4px;">Artikel & Tips Membaca</h1>
  <p style="color:var(--ink-muted);">Rekomendasi, review, dan wawasan seputar dunia buku</p>
</div>
<section class="section">
  <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:32px;">
    <a href="{{ route('articles.index') }}"
       style="padding:7px 18px; border-radius:20px; font-size:0.8rem; font-weight:500; border:1.5px solid var(--rose-light); text-decoration:none; background:{{ !request('category') ? 'var(--rose-deep)' : 'white' }}; color:{{ !request('category') ? 'white' : 'var(--ink-soft)' }};">Semua</a>
    @foreach($categories as $cat)
    <a href="{{ route('articles.index', ['category'=>$cat]) }}"
       style="padding:7px 18px; border-radius:20px; font-size:0.8rem; font-weight:500; border:1.5px solid var(--rose-light); text-decoration:none; background:{{ request('category')==$cat ? 'var(--rose-deep)' : 'white' }}; color:{{ request('category')==$cat ? 'white' : 'var(--ink-soft)' }};">{{ $cat }}</a>
    @endforeach
  </div>

  @if($articles->count() && !request('category'))
    @php $featured = $articles->first(); @endphp
    <div onclick="window.location='{{ route('articles.show', $featured) }}'"
         style="display:grid; grid-template-columns:1fr 1fr; gap:32px; background:white; border-radius:var(--radius-lg); border:1px solid var(--rose-light); overflow:hidden; cursor:pointer; margin-bottom:32px;">
      <div style="height:260px; background:{{ $featured->cover_color }}; position:relative; overflow:hidden;">
        <img src="{{ $featured->cover_image_url }}" alt="{{ $featured->title }}"
             style="width:100%; height:100%; object-fit:cover; display:block;">
      </div>
      <div style="padding:28px; display:flex; flex-direction:column; justify-content:center;">
        <span class="badge badge-rose" style="margin-bottom:10px; width:fit-content;">★ Artikel Pilihan</span>
        <span class="badge badge-sky" style="margin-bottom:12px; width:fit-content;">{{ $featured->category }}</span>
        <h2 style="font-size:1.3rem; margin-bottom:12px; line-height:1.35;">{{ $featured->title }}</h2>
        <p style="font-size:0.875rem; color:var(--ink-muted); line-height:1.7; margin-bottom:16px;">{{ $featured->excerpt }}</p>
        <div style="font-size:0.78rem; color:var(--ink-muted);"><i class="ti ti-calendar"></i> {{ $featured->created_at->format('d M Y') }} · {{ $featured->author }}</div>
      </div>
    </div>
    <div class="articles-grid">
      @foreach($articles->skip(1) as $article)
      <a href="{{ route('articles.show', $article) }}" class="card" style="text-decoration:none;">
        <div style="height:170px; background:{{ $article->cover_color }}; position:relative; overflow:hidden;">
          <img src="{{ $article->cover_image_url }}" alt="{{ $article->title }}"
               style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0;"
               onerror="this.style.display='none'">
          <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; font-size:2rem; color:rgba(255,255,255,0.2);">
            <i class="ti ti-book-2"></i>
          </div>
        </div>
        <div style="padding:18px;">
          <span class="badge badge-sky" style="margin-bottom:10px;">{{ $article->category }}</span>
          <h3 style="font-size:1rem; margin-bottom:8px; line-height:1.4; color:var(--ink);">{{ $article->title }}</h3>
          <p style="font-size:0.82rem; color:var(--ink-muted); display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">{{ $article->excerpt }}</p>
          <p style="font-size:0.75rem; color:var(--ink-muted); margin-top:10px;"><i class="ti ti-calendar"></i> {{ $article->created_at->format('d M Y') }}</p>
        </div>
      </a>
      @endforeach
    </div>
  @else
    <div class="articles-grid">
      @forelse($articles as $article)
      <a href="{{ route('articles.show', $article) }}" class="card" style="text-decoration:none;">
        <div style="height:170px; background:{{ $article->cover_color }}; position:relative; overflow:hidden;">
          <img src="{{ $article->cover_image_url }}" alt="{{ $article->title }}"
               style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0;"
               onerror="this.style.display='none'">
          <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; font-size:2rem; color:rgba(255,255,255,0.2);">
            <i class="ti ti-book-2"></i>
          </div>
        </div>
        <div style="padding:18px;">
          <span class="badge badge-sky" style="margin-bottom:10px;">{{ $article->category }}</span>
          <h3 style="font-size:1rem; margin-bottom:8px; line-height:1.4; color:var(--ink);">{{ $article->title }}</h3>
          <p style="font-size:0.82rem; color:var(--ink-muted); display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">{{ $article->excerpt }}</p>
          <p style="font-size:0.75rem; color:var(--ink-muted); margin-top:10px;"><i class="ti ti-calendar"></i> {{ $article->created_at->format('d M Y') }}</p>
        </div>
      </a>
      @empty
      <div style="grid-column:1/-1; text-align:center; padding:60px 0; color:var(--ink-muted);">Belum ada artikel untuk kategori ini.</div>
      @endforelse
    </div>
  @endif
  <div class="pagination">{{ $articles->withQueryString()->links() }}</div>
</section>
@endsection