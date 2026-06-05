@extends('layouts.admin')
@section('title','Dashboard')
@section('page-title','Dashboard')
@section('content')
<p class="page-title">Dashboard</p>
<p class="page-subtitle">Ringkasan performa toko Novella</p>

<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-icon rose" style="float:right;"><i class="ti ti-currency-dollar"></i></div>
    <p class="stat-label">Total Pendapatan</p>
    <p class="stat-value">Rp {{ number_format($totalRevenue/1000000,1) }}jt</p>
    <p class="stat-change up"><i class="ti ti-trending-up"></i> Dari pesanan selesai</p>
  </div>
  <div class="stat-card">
    <div class="stat-icon sky" style="float:right;"><i class="ti ti-shopping-cart"></i></div>
    <p class="stat-label">Total Transaksi</p>
    <p class="stat-value">{{ $totalOrders }}</p>
    <p class="stat-change">{{ $pendingOrders }} menunggu</p>
  </div>
  <div class="stat-card">
    <div class="stat-icon green" style="float:right;"><i class="ti ti-books"></i></div>
    <p class="stat-label">Total Produk</p>
    <p class="stat-value">{{ $totalBooks }}</p>
    <p class="stat-change up">Aktif semua</p>
  </div>
  <div class="stat-card">
    <div class="stat-icon amber" style="float:right;"><i class="ti ti-users"></i></div>
    <p class="stat-label">Total Pengguna</p>
    <p class="stat-value">{{ $totalUsers }}</p>
  </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-bottom:20px;">
  <!-- TOP BOOKS -->
  <div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:18px;">
    <p style="font-size:0.875rem; font-weight:500; color:var(--ink); margin-bottom:16px;">Buku Terlaris</p>
    @foreach($topBooks as $i => $book)
    <div style="display:flex; align-items:center; gap:12px; padding:9px 0; {{ !$loop->last ? 'border-bottom:1px solid var(--linen);' : '' }}">
      <span style="font-size:0.72rem; font-weight:600; color:var(--rose-deep); width:16px;">{{ $i+1 }}</span>
      {{-- Cover dengan gambar kalau ada --}}
      <div style="width:32px; height:42px; border-radius:4px; background:{{ $book->cover_color }}; flex-shrink:0; overflow:hidden; position:relative;">
        @if($book->cover_image)
          <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}"
               style="width:100%; height:100%; object-fit:cover; display:block;">
        @else
          <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:rgba(255,255,255,0.7); font-size:0.7rem;">
            <i class="ti ti-book"></i>
          </div>
        @endif
      </div>
      <div style="flex:1; min-width:0;">
        <p style="font-size:0.82rem; font-weight:500; color:var(--ink); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $book->title }}</p>
        <p style="font-size:0.72rem; color:var(--ink-muted);">{{ number_format($book->sold,0,',','.') }} terjual</p>
      </div>
    </div>
    @endforeach
  </div>

  <!-- SALES BY GENRE -->
  <div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:18px;">
    <p style="font-size:0.875rem; font-weight:500; color:var(--ink); margin-bottom:16px;">Penjualan per Genre</p>
    @php
      $maxSales = $salesByGenre->max('total') ?: 1;
      $colors   = ['#C06888','#7AADCC','#9A8ABB','#E8A0B8','#5DCAA5','#EF9F27'];
    @endphp
    @foreach($salesByGenre as $i => $item)
    <div style="margin-bottom:10px;">
      <div style="display:flex; justify-content:space-between; font-size:0.78rem; margin-bottom:4px;">
        <span style="color:var(--ink-soft);">{{ $item->genre }}</span>
        <span style="font-weight:500;">{{ $item->total }}</span>
      </div>
      <div style="height:6px; background:var(--linen); border-radius:3px; overflow:hidden;">
        <div style="height:100%; width:{{ ($item->total/$maxSales)*100 }}%; background:{{ $colors[$i % count($colors)] }}; border-radius:3px;"></div>
      </div>
    </div>
    @endforeach
  </div>
</div>

<!-- RECENT ORDERS -->
<div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:18px;">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
    <p style="font-size:0.875rem; font-weight:500; color:var(--ink);">Transaksi Terbaru</p>
    <a href="{{ route('admin.orders.index') }}" style="font-size:0.8rem; color:var(--rose-deep);">Lihat semua &rarr;</a>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th>ID</th><th>Pembeli</th><th>Total</th><th>Metode</th><th>Status</th><th>Tanggal</th></tr>
      </thead>
      <tbody>
        @foreach($recentOrders as $order)
        <tr>
          <td style="font-weight:500; color:var(--ink);">{{ $order->order_number }}</td>
          <td>{{ $order->user->name ?? '-' }}</td>
          <td style="color:var(--rose-deep); font-weight:500;">Rp {{ number_format($order->total_price,0,',','.') }}</td>
          <td style="color:var(--ink-muted);">{{ $order->payment_method }}</td>
          <td><span class="badge {{ $order->status_color }}">{{ $order->status_label }}</span></td>
          <td style="color:var(--ink-muted);">{{ $order->created_at->format('d M Y') }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection