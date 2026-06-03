@extends('layouts.app')
@section('title','Riwayat Pesanan')
@section('content')
<div style="background:white; border-bottom:1px solid var(--rose-light); padding:28px 5%;">
  <h1 style="font-size:1.8rem; margin-bottom:4px;">Riwayat Pesanan</h1>
  <p style="color:var(--ink-muted);">Semua pesanan yang pernah kamu buat di Novella</p>
</div>

@if(request('success'))
<div style="padding:0 5%; margin-top:16px;">
  <div class="alert alert-success"><i class="ti ti-check"></i> Pembayaran berhasil! Pesananmu sedang diproses.</div>
</div>
@endif
@if(request('pending'))
<div style="padding:0 5%; margin-top:16px;">
  <div class="alert alert-info"><i class="ti ti-clock"></i> Pesanan menunggu pembayaran. Selesaikan pembayaranmu segera.</div>
</div>
@endif
@if(session('success'))
<div style="padding:0 5%; margin-top:16px;">
  <div class="alert alert-success"><i class="ti ti-check"></i> {{ session('success') }}</div>
</div>
@endif

<section class="section">
  @forelse($orders as $order)
  <div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:20px 24px; margin-bottom:14px; transition:var(--transition);"
       onmouseover="this.style.borderColor='var(--rose)'" onmouseout="this.style.borderColor='var(--rose-light)'">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; flex-wrap:wrap; gap:8px;">
      <div>
        <p style="font-size:0.72rem; color:var(--ink-muted); margin-bottom:2px;">ID Pesanan</p>
        <p style="font-weight:500; font-size:0.95rem; color:var(--ink);">{{ $order->order_number }}</p>
      </div>
      <span class="badge {{ $order->status_color }}">{{ $order->status_label }}</span>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:14px;">
      @foreach($order->items as $item)
      <span style="font-size:0.78rem; padding:3px 10px; border-radius:10px; background:var(--blush); border:1px solid var(--rose-light); color:var(--ink-soft);">
        <i class="ti ti-book" style="font-size:0.72rem;"></i> {{ $item->book_title }} x{{ $item->quantity }}
      </span>
      @endforeach
    </div>
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
      <div style="display:flex; gap:16px; font-size:0.8rem; color:var(--ink-muted);">
        <span><i class="ti ti-calendar"></i> {{ $order->created_at->format('d M Y') }}</span>
        <span><i class="ti ti-truck"></i> {{ $order->shipping_method }}</span>
        <span><i class="ti ti-credit-card"></i> {{ $order->payment_method }}</span>
      </div>
      <div style="display:flex; align-items:center; gap:14px;">
        <span style="font-weight:500; color:var(--rose-deep); font-family:var(--font-head); font-size:1rem;">
          Rp {{ number_format($order->total_price,0,',','.') }}
        </span>
        @if($order->status === 'selesai')
          <button class="btn btn-outline btn-sm"><i class="ti ti-star"></i> Ulasan</button>
        @endif
        @if($order->status === 'pending')
          <form action="{{ route('order.cancel', $order->id) }}" method="POST"
                onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
            @csrf @method('PATCH')
            <button type="submit" class="btn btn-sm"
              style="border:1.5px solid #D4608A; color:#D4608A; background:white; border-radius:20px; padding:5px 14px; font-size:0.78rem; cursor:pointer; transition:var(--transition);"
              onmouseover="this.style.background='#fdf0f5'" onmouseout="this.style.background='white'">
              <i class="ti ti-x"></i> Batalkan
            </button>
          </form>
        @endif
      </div>
    </div>
  </div>
  @empty
  <div style="text-align:center; padding:80px 20px;">
    <i class="ti ti-package" style="font-size:3rem; color:var(--rose-light); display:block; margin-bottom:16px;"></i>
    <h3 style="margin-bottom:8px;">Belum ada pesanan</h3>
    <p style="color:var(--ink-muted); margin-bottom:24px;">Yuk mulai belanja buku favoritmu!</p>
    <a href="{{ route('books.index') }}" class="btn btn-primary">Lihat Katalog</a>
  </div>
  @endforelse
</section>
@endsection