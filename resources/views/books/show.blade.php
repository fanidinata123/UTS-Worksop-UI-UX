@extends('layouts.app')
@section('title', $book->title)
@section('styles')
<style>
.detail-layout { display:grid; grid-template-columns:300px 1fr; gap:44px; padding:36px 5%; }
.cover-large { width:100%; aspect-ratio:3/4; border-radius:var(--radius-md); overflow:hidden; position:relative; box-shadow:8px 16px 40px rgba(0,0,0,0.14); position:sticky; top:88px; }
.tab-btns { display:flex; border-bottom:2px solid var(--rose-light); margin-bottom:20px; }
.tab-btn { padding:10px 20px; font-size:0.875rem; font-weight:500; color:var(--ink-muted); background:none; border:none; border-bottom:2px solid transparent; margin-bottom:-2px; cursor:pointer; transition:var(--transition); }
.tab-btn.active { color:var(--rose-deep); border-bottom-color:var(--rose-deep); }
.tab-pane { display:none; }
.tab-pane.active { display:block; }
.qty-ctrl { display:flex; align-items:center; border:1.5px solid var(--rose-light); border-radius:var(--radius-xl); overflow:hidden; width:fit-content; }
.qty-btn { width:36px; height:36px; background:white; border:none; font-size:1.1rem; color:var(--ink); cursor:pointer; transition:var(--transition); }
.qty-btn:hover { background:var(--rose-light); color:var(--rose-deep); }
.qty-val { width:44px; text-align:center; font-size:0.9rem; font-weight:500; border:none; outline:none; font-family:var(--font-body); background:white; }
.review-card { background:var(--blush); border-radius:var(--radius-sm); padding:16px 18px; margin-bottom:12px; border:1px solid var(--rose-light); }
.star-rating { display:flex; gap:4px; }
.star-rating i { font-size:1.1rem; color:#E5E5E5; cursor:pointer; transition:var(--transition); }
.star-rating i.active, .star-rating i:hover ~ i { color:#E5E5E5; }
.star-rating i.active { color:#EF9F27; }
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
    {{-- COVER BUKU --}}
    <div class="cover-large" style="background:{{ $book->cover_color }};">
      @if($book->cover_image)
        <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}"
             style="width:100%; height:100%; object-fit:cover; display:block;">
      @else
        <div style="width:100%; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:12px; font-family:var(--font-head); font-style:italic; color:rgba(255,255,255,0.85); font-size:1rem; text-align:center; padding:20px;">
          <i class="ti ti-book" style="font-size:2.8rem; opacity:0.7;"></i>
          <span>{{ $book->title }}</span>
        </div>
      @endif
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

    {{-- TABS --}}
    <div class="tab-btns">
      <button class="tab-btn active" onclick="showTab('desc', this)">Deskripsi Singkat</button>
      <button class="tab-btn" onclick="showTab('detail', this)">Detail Buku</button>
      <button class="tab-btn" onclick="showTab('review', this)">Ulasan ({{ $reviews->count() }})</button>
    </div>

    {{-- TAB DESKRIPSI --}}
    <div class="tab-pane active" id="tab-desc">
      @if($book->description)
        <div style="line-height:1.85; color:var(--ink-soft); font-size:0.9rem;">
          {!! nl2br(e($book->description)) !!}
        </div>
      @else
        <p style="color:var(--ink-muted); font-style:italic;">Deskripsi belum tersedia.</p>
      @endif
    </div>

    {{-- TAB DETAIL --}}
    <div class="tab-pane" id="tab-detail">
      @if($book->detail)
        <div style="line-height:1.85; color:var(--ink-soft); font-size:0.9rem; margin-bottom:24px;">
          {!! nl2br(e($book->detail)) !!}
        </div>
        <hr style="border:none; border-top:1px solid var(--rose-light); margin-bottom:20px;">
      @endif
      <table style="width:100%; font-size:0.875rem;">
        <tr style="border-bottom:1px solid var(--linen);"><td style="padding:10px 0; color:var(--ink-muted); width:130px;">Penulis</td><td style="padding:10px 0; color:var(--ink);">{{ $book->author }}</td></tr>
        <tr style="border-bottom:1px solid var(--linen);"><td style="padding:10px 0; color:var(--ink-muted);">Genre</td><td style="padding:10px 0; color:var(--ink);">{{ $book->genre }}</td></tr>
        <tr style="border-bottom:1px solid var(--linen);"><td style="padding:10px 0; color:var(--ink-muted);">Bahasa</td><td style="padding:10px 0; color:var(--ink);">Indonesia</td></tr>
        <tr style="border-bottom:1px solid var(--linen);"><td style="padding:10px 0; color:var(--ink-muted);">Rating</td><td style="padding:10px 0; color:var(--ink);">{{ $book->rating }}/5.0</td></tr>
        <tr style="border-bottom:1px solid var(--linen);"><td style="padding:10px 0; color:var(--ink-muted);">Terjual</td><td style="padding:10px 0; color:var(--ink);">{{ number_format($book->sold,0,',','.') }} eksemplar</td></tr>
        <tr><td style="padding:10px 0; color:var(--ink-muted);">Stok</td><td style="padding:10px 0; color:var(--ink);">{{ $book->stock }} tersisa</td></tr>
      </table>
    </div>

    {{-- TAB ULASAN --}}
    <div class="tab-pane" id="tab-review">
      {{-- Form tulis ulasan --}}
      @auth
      <div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:20px; margin-bottom:24px;">
        <h4 style="margin-bottom:16px; font-size:0.95rem;">Tulis Ulasanmu</h4>
        <form action="{{ route('books.review', $book) }}" method="POST">
          @csrf
          <div style="margin-bottom:14px;">
            <p style="font-size:0.82rem; font-weight:500; color:var(--ink); margin-bottom:8px;">Rating</p>
            <div class="star-rating" id="star-rating">
              @for($s = 1; $s <= 5; $s++)
                <i class="ti ti-star" data-val="{{ $s }}" onclick="setRating({{ $s }})"></i>
              @endfor
            </div>
            <input type="hidden" name="rating" id="rating-val" value="5">
          </div>
          <div class="form-group">
            <label class="form-label">Nama</label>
            <input type="text" name="reviewer_name" class="form-control"
                   value="{{ auth()->user()->name }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Ulasan</label>
            <textarea name="comment" class="form-control" rows="3"
                      placeholder="Ceritakan pengalamanmu membaca buku ini..." required></textarea>
          </div>
          <button type="submit" class="btn btn-rose btn-sm">
            <i class="ti ti-send"></i> Kirim Ulasan
          </button>
        </form>
      </div>
      @else
      <div style="background:var(--blush); border-radius:var(--radius-sm); padding:14px 16px; margin-bottom:20px; text-align:center;">
        <p style="font-size:0.875rem; color:var(--ink-muted);">
          <a href="{{ route('login') }}" style="color:var(--rose-deep); font-weight:500;">Masuk</a> untuk menulis ulasan.
        </p>
      </div>
      @endauth

      {{-- Daftar ulasan --}}
      @forelse($reviews as $review)
      <div class="review-card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
          <strong style="font-size:0.875rem;">{{ $review->reviewer_name }}</strong>
          <span style="font-size:0.75rem; color:var(--ink-muted);">{{ $review->created_at->format('d M Y') }}</span>
        </div>
        <div style="color:#EF9F27; font-size:0.85rem; margin-bottom:8px;">
          @for($s = 1; $s <= 5; $s++)
            @if($s <= $review->rating) ★ @else ☆ @endif
          @endfor
        </div>
        <p style="font-size:0.875rem; color:var(--ink-soft);">{{ $review->comment }}</p>
      </div>
      @empty
      <p style="color:var(--ink-muted); font-style:italic; text-align:center; padding:24px 0;">
        Belum ada ulasan. Jadilah yang pertama!
      </p>
      @endforelse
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
      <div class="book-cover-placeholder" style="background:{{ $b->cover_color }}; padding:0; overflow:hidden; position:relative;">
        <img src="{{ $b->cover_image_url }}" alt="{{ $b->title }}"
             style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0;"
             onerror="this.style.display='none'">
        <div style="position:relative; z-index:1; display:flex; flex-direction:column; align-items:center; justify-content:center; width:100%; height:100%; gap:4px;">
          <i class="ti ti-book" style="font-size:1.8rem;opacity:0.4;"></i>
          <span>{{ Str::limit($b->title,25) }}</span>
        </div>
      </div>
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
function setRating(val) {
  document.getElementById('rating-val').value = val;
  document.querySelectorAll('#star-rating i').forEach(function(s, i) {
    s.classList.toggle('active', i < val);
    s.classList.toggle('ti-star-filled', i < val);
    s.classList.toggle('ti-star', i >= val);
  });
}
// Set default 5 stars
setRating(5);
</script>
@endsection