@extends('layouts.app')
@section('title','Keranjang Belanja')
@section('styles')
<style>
.cart-layout { display:grid; grid-template-columns:1fr 330px; gap:24px; padding:32px 5%; }
.cart-item { background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:16px 20px; display:flex; gap:16px; align-items:center; margin-bottom:12px; transition:var(--transition); }
.cart-item:hover { border-color:var(--rose); }
.cart-cover { width:58px; height:78px; border-radius:6px; display:flex; align-items:center; justify-content:center; color:rgba(255,255,255,0.8); font-size:1.2rem; flex-shrink:0; }
.qty-ctrl { display:flex; align-items:center; border:1.5px solid var(--rose-light); border-radius:20px; overflow:hidden; }
.qty-btn-sm { width:32px; height:32px; background:white; border:none; font-size:1rem; color:var(--ink); cursor:pointer; transition:var(--transition); }
.qty-btn-sm:hover { background:var(--rose-light); color:var(--rose-deep); }
.qty-num { width:36px; text-align:center; font-size:0.875rem; font-weight:500; }
@media (max-width:768px) { .cart-layout { grid-template-columns:1fr; } }
</style>
@endsection
@section('content')
<div style="background:white; border-bottom:1px solid var(--rose-light); padding:24px 5%;">
  <h1 style="font-size:1.8rem; margin-bottom:4px;">Keranjang Belanja</h1>
  <p style="color:var(--ink-muted);">{{ count($cart) }} item dalam keranjang</p>
</div>

<div class="cart-layout">
  <div>
    @forelse($cart as $id => $item)
    <div class="cart-item">
      <div class="cart-cover" style="background:{{ $item['cover'] }};"><i class="ti ti-book"></i></div>
      <div style="flex:1;">
        <p style="font-family:var(--font-head); font-size:0.95rem; font-weight:500; color:var(--ink); margin-bottom:2px;">{{ $item['title'] }}</p>
        <p style="font-size:0.78rem; color:var(--ink-muted); margin-bottom:10px;">{{ $item['author'] }}</p>
        <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">
          <span style="font-size:0.95rem; font-weight:500; color:var(--rose-deep);">Rp {{ number_format($item['price'],0,',','.') }}</span>
          <div class="qty-ctrl">
            <form action="{{ route('cart.update', $id) }}" method="POST" style="display:contents;">
              @csrf @method('PATCH')
              <button type="submit" name="qty" value="{{ max(1,$item['qty']-1) }}" class="qty-btn-sm">−</button>
            </form>
            <span class="qty-num">{{ $item['qty'] }}</span>
            <form action="{{ route('cart.update', $id) }}" method="POST" style="display:contents;">
              @csrf @method('PATCH')
              <button type="submit" name="qty" value="{{ $item['qty']+1 }}" class="qty-btn-sm">+</button>
            </form>
          </div>
          <span style="font-size:0.82rem; color:var(--ink-muted);">= Rp {{ number_format($item['price']*$item['qty'],0,',','.') }}</span>
        </div>
      </div>
      <form action="{{ route('cart.remove', $id) }}" method="POST">
        @csrf @method('DELETE')
        <button type="submit" style="background:none; color:var(--ink-muted); font-size:1.1rem; padding:6px; border:none; cursor:pointer; border-radius:8px; transition:var(--transition);"
          onmouseover="this.style.color='var(--rose-deep)'" onmouseout="this.style.color='var(--ink-muted)'">
          <i class="ti ti-trash"></i>
        </button>
      </form>
    </div>
    @empty
    <div style="text-align:center; padding:80px 20px; background:white; border-radius:var(--radius-md); border:1px solid var(--rose-light);">
      <i class="ti ti-shopping-cart" style="font-size:3rem; color:var(--rose-light); display:block; margin-bottom:16px;"></i>
      <h3 style="margin-bottom:8px;">Keranjangmu kosong</h3>
      <p style="color:var(--ink-muted); margin-bottom:24px;">Yuk temukan buku favoritmu!</p>
      <a href="{{ route('books.index') }}" class="btn btn-primary">Lihat Katalog</a>
    </div>
    @endforelse
  </div>

  @if(count($cart))
  <div>
    <div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:22px; position:sticky; top:88px;">
      <h4 style="margin-bottom:18px;">Ringkasan Pesanan</h4>
      @foreach($cart as $item)
      <div style="display:flex; justify-content:space-between; font-size:0.82rem; padding:6px 0; color:var(--ink-muted);">
        <span>{{ Str::limit($item['title'], 22) }} x{{ $item['qty'] }}</span>
        <span>Rp {{ number_format($item['price']*$item['qty'],0,',','.') }}</span>
      </div>
      @endforeach
      <div style="display:flex; justify-content:space-between; font-size:0.875rem; padding:8px 0; color:var(--ink-muted); border-top:1px solid var(--linen); margin-top:8px;">
        <span>Ongkos Kirim</span><span style="color:#2D7A4F;">Gratis</span>
      </div>
      <div style="display:flex; justify-content:space-between; font-size:1rem; font-weight:500; padding:12px 0; border-top:1px solid var(--rose-light); margin-top:4px;">
        <span>Total</span>
        <span style="color:var(--rose-deep); font-family:var(--font-head);">Rp {{ number_format($total,0,',','.') }}</span>
      </div>
      <a href="{{ route('checkout') }}" class="btn btn-primary btn-full" style="margin-top:8px;">
        <i class="ti ti-credit-card"></i> Lanjut Pembayaran
      </a>
      <a href="{{ route('books.index') }}" class="btn btn-outline btn-full btn-sm" style="margin-top:10px;">← Lanjut Belanja</a>
    </div>
  </div>
  @endif
</div>
@endsection