@extends('layouts.app')
@section('title', $book->title)
@section('styles')
<style>
.detail-layout { display:grid; grid-template-columns:300px 1fr; gap:44px; padding:36px 5%; }
.cover-large { width:100%; aspect-ratio:3/4; border-radius:var(--radius-md); display:flex; flex-direction:column; align-items:center; justify-content:center; gap:12px; font-family:var(--font-head); font-style:italic; color:rgba(255,255,255,0.85); font-size:1rem; text-align:center; padding:20px; box-shadow:8px 16px 40px rgba(0,0,0,0.14); border-left:6px solid rgba(255,255,255,0.18); position:sticky; top:88px; }
.tab-btns { display:flex; border-bottom:2px solid var(--rose-light); margin-bottom:20px; }
.tab-btn { padding:10px 20px; font-size:0.875rem; font-weight:500; color:var(--ink-muted); background:none; border:none; border-bottom:2px solid transparent; margin-bottom:-2px; cursor:pointer; transition:var(--transition); }
.tab-btn.active { color:var(--rose-deep); border-bottom-color:var(--rose-deep); }
.tab-pane { display:none; }
.tab-pane.active { display:block; }
.qty-ctrl { display:flex; align-items:center; border:1.5px solid var(--rose-light); border-radius:var(--radius-xl); overflow:hidden; width:fit-content; }
.qty-btn { width:36px; height:36px; background:white; border:none; font-size:1.1rem; color:var(--ink); cursor:pointer; transition:var(--transition); }
.qty-btn:hover { background:var(--rose-light); color:var(--rose-deep); }
.qty-val { width:44px; text-align:center; font-size:0.9rem; font-weight:500; border:none; outline:none; font-family:var(--font-body); background:white; }
@media (max-width:768px) { .detail-layout { grid-template-columns:1fr; } .cover-large { position:static; max-width:240px; margin:0 auto; } }
</style>
@endsection
@section('content')
<div style="background:white; border-bottom:1px solid var(--rose-light); padding:14px 5%;">
  <div style="display:flex; align-items:center; gap:8px; font-size:0.8rem; color:var(--ink-muted);">
    <a href="{{ route('home') }}" style="color:var(--ink-muted);">Beranda</a>
    <i class="ti ti-chevron-right" style="font-size:0.72rem;"></i>
    <a href="{{ route('books.index') }}" style="color:var(--ink-muted);">Katalog</a>
    <i class="ti ti-chevron-right" style="font-size:0.72rem;"></i>
    <span style="color:var(--rose-deep);">{{ Str::limit($book->title, 40) }}</span>
  </div>
</div>

<div class="detail-layout">
  <div>
    <div class="cover-large" style="background:{{ $book->cover_color }};">
      <i class="ti ti-book" style="font-size:2.8rem; opacity:0.7;"></i>
      <span>{{ $book->title }}</span>
    </div>
  </div>

  <div>
    <span class="badge badge-sky" style="margin-bottom:12px;">{{ $book->genre }}</span>
    <h1 style="font-size:2rem; margin-bottom:8px;">{{ $book->title }}</h1>
    <p style="font-size:1rem; color:var(--ink-muted); margin-bottom:16px;">
      oleh <strong style="color:var(--ink);">{{ $book->author }}</strong>
    </p>

    <div style="display:flex; align-items:center; gap:10px; margin-bottom:20px;">
      <span style="color:#EF9F27; font-size:1rem;">
        @for($i = 1; $i <= 5; $i++)
          @if($i <= round($book->rating))
            <i class="ti ti-star-filled"></i>
          @else
            <i class="ti ti-star"></i>
          @endif
        @endfor
      </span>
      <span style="font-size:0.875rem; color:var(--ink-muted);">
        {{ $book->rating }} ({{ number_format($book->sold,0,',','.') }} terjual)
      </span>
    </div>

    <div style="display:flex; align-items:center; gap:12px; margin-bottom:28px;">
      <span style="font-size:2rem; font-weight:600; font-family:var(--font-head); color:var(--rose-deep);">
        Rp {{ number_format($book->price,0,',','.') }}
      </span>
      @if($book->original_price)
        <span style="font-size:1rem; color:var(--ink-muted); text-decoration:line-through;">
          Rp {{ number_format($book->original_price,0,',','.') }}
        </span>
        <span class="badge badge-rose">Hemat {{ $book->discount }}%</span>
      @endif
    </div>

    <hr style="border:none; border-top:1px solid var(--rose-light); margin-bottom:24px;">

    <p style="font-size:0.82rem; font-weight:500; color:var(--ink); margin-bottom:10px;">Jumlah</p>
    <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
      <div class="qty-ctrl">
        <button class="qty-btn" onclick="changeQty(-1)">−</button>
        <input type="number" class="qty-val" id="qty" value="1" min="1" max="{{ $book->stock }}">
        <button class="qty-btn" onclick="changeQty(1)">+</button>
      </div>
      <span style="font-size:0.82rem; color:var(--ink-muted);">
        Stok: <strong style="color:var(--ink);">{{ $book->stock }} tersisa</strong>
      </span>
    </div>

    <div style="display:flex; gap:12px; margin-bottom:32px; flex-wrap:wrap;">
      <form action="{{ route('cart.add') }}" method="POST" style="flex:1; min-width:160px;">
        @csrf
        <input type="hidden" name="book_id" value="{{ $book->id }}">
        <input type="hidden" name="qty" id="form-qty" value="1">
        <button type="submit" class="btn btn-primary btn-full"
          onclick="document.getElementById('form-qty').value = document.getElementById('qty').value">
          <i class="ti ti-shopping-cart"></i> Tambah ke Keranjang
        </button>
      </form>
      <form action="{{ route('cart.add') }}" method="POST" style="flex:1; min-width:160px;">
        @csrf
        <input type="hidden" name="book_id" value="{{ $book->id }}">
        <input type="hidden" name="qty" value="1">
        <button type="submit" class="btn btn-rose btn-full">
          <i class="ti ti-bolt"></i> Beli Sekarang
        </button>
      </form>
    </div>

    <div class="tab-btns">
      <button class="tab-btn active" onclick="showTab('desc', this)">Deskripsi</button>
      <button class="tab-btn" onclick="showTab('detail', this)">Detail</button>
      <button class="tab-btn" onclick="showTab('review', this)">Ulasan</button>
    </div>

    <div class="tab-pane active" id="tab-desc">
      <p style="line-height:1.85; color:var(--ink-soft);">{{ $book->description ?? 'Tidak ada deskripsi.' }}</p>
    </div>
    <div class="tab-pane" id="tab-detail">
      <table style="width:100%; font-size:0.875rem;">
        <tr style="border-bottom:1px solid var(--linen);"><td style="padding:10px 0; color:var(--ink-muted); width:130px;">Penulis</td><td style="padding:10px 0; color:var(--ink);">{{ $book->author }}</td></tr>
        <tr style="border-bottom:1px solid var(--linen);"><td style="padding:10px 0; color:var(--ink-muted);">Genre</td><td style="padding:10px 0; color:var(--ink);">{{ $book->genre }}</td></tr>
        <tr style="border-bottom:1px solid var(--linen);"><td style="padding:10px 0; color:var(--ink-muted);">Bahasa</td><td style="padding:10px 0; color:var(--ink);">Indonesia</td></tr>
        <tr style="border-bottom:1px solid var(--linen);"><td style="padding:10px 0; color:var(--ink-muted);">Rating</td><td style="padding:10px 0; color:var(--ink);">{{ $book->rating }}/5.0</td></tr>
        <tr style="border-bottom:1px solid var(--linen);"><td style="padding:10px 0; color:var(--ink-muted);">Terjual</td><td style="padding:10px 0; color:var(--ink);">{{ number_format($book->sold,0,',','.') }} eksemplar</td></tr>
        <tr><td style="padding:10px 0; color:var(--ink-muted);">Stok</td><td style="padding:10px 0; color:var(--ink);">{{ $book->stock }} tersisa</td></tr>
      </table>
    </div>
    <div class="tab-pane" id="tab-review">
      <div style="display:flex; flex-direction:column; gap:12px;">
        <div style="background:var(--blush); border-radius:var(--radius-sm); padding:14px 16px;">
          <div style="display:flex; justify-content:space-between; margin-bottom:6px;"><strong style="font-size:0.875rem;">Budi S.</strong><span style="font-size:0.75rem; color:var(--ink-muted);">10 Mei 2025</span></div>
          <div style="color:#EF9F27; font-size:0.85rem; margin-bottom:6px;">★★★★★</div>
          <p style="font-size:0.875rem; color:var(--ink-soft);">Bukunya sangat bagus, pengiriman cepat!</p>
        </div>
        <div style="background:var(--blush); border-radius:var(--radius-sm); padding:14px 16px;">
          <div style="display:flex; justify-content:space-between; margin-bottom:6px;"><strong style="font-size:0.875rem;">Citra D.</strong><span style="font-size:0.75rem; color:var(--ink-muted);">8 Mei 2025</span></div>
          <div style="color:#EF9F27; font-size:0.85rem; margin-bottom:6px;">★★★★☆</div>
          <p style="font-size:0.875rem; color:var(--ink-soft);">Ceritanya menarik, recommended!</p>
        </div>
      </div>
    </div>
  </div>
</div>

@if($related->count())
<section class="section" style="background:white; border-top:1px solid var(--rose-light);">
  <p class="section-label">Rekomendasi</p>
  <h2 style="margin-bottom:24px;">Buku Serupa</h2>
  <div class="books-grid">
    @foreach($related as $b)
    <a href="{{ route('books.show', $b) }}" class="card book-card">
      <div class="book-cover-placeholder" style="background:{{ $b->cover_color }};"><i class="ti ti-book" style="font-size:1.8rem;opacity:0.7;"></i><span>{{ Str::limit($b->title,25) }}</span></div>
      <div class="book-info">
        <p class="book-genre">{{ $b->genre }}</p>
        <p class="book-title">{{ $b->title }}</p>
        <p class="book-author">{{ $b->author }}</p>
        <span class="book-price">Rp {{ number_format($b->price,0,',','.') }}</span>
      </div>
    </a>
    @endforeach
  </div>
</section>
@endif
@endsection
@section('scripts')
<script>
function changeQty(d) {
  var el = document.getElementById('qty');
  el.value = Math.max(1, Math.min({{ $book->stock }}, parseInt(el.value) + d));
}
function showTab(name, btn) {
  document.querySelectorAll('.tab-btn').forEach(function(b){ b.classList.remove('active'); });
  document.querySelectorAll('.tab-pane').forEach(function(p){ p.classList.remove('active'); });
  btn.classList.add('active');
  document.getElementById('tab-'+name).classList.add('active');
}
</script>
@endsection