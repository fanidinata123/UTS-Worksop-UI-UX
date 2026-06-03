@extends('layouts.admin')
@section('title','Kelola Transaksi')
@section('page-title','Kelola Transaksi')
@section('content')
<p class="page-title">Kelola Transaksi</p>
<p class="page-subtitle">Pantau dan perbarui status semua pesanan</p>

<div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:18px;">
  <a href="{{ route('admin.orders.index') }}"
     style="padding:6px 16px; border-radius:20px; font-size:0.8rem; font-weight:500; text-decoration:none;
            border:1.5px solid {{ !request('status') ? 'var(--rose-deep)' : 'var(--rose-light)' }};
            background:{{ !request('status') ? 'var(--rose-deep)' : 'white' }};
            color:{{ !request('status') ? 'white' : 'var(--ink-soft)' }};">Semua</a>
  @foreach(['pending'=>'Pending','proses'=>'Diproses','dikirim'=>'Dikirim','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'] as $val => $label)
  <a href="{{ route('admin.orders.index', ['status'=>$val]) }}"
     style="padding:6px 16px; border-radius:20px; font-size:0.8rem; font-weight:500; text-decoration:none;
            border:1.5px solid {{ request('status')==$val ? 'var(--rose-deep)' : 'var(--rose-light)' }};
            background:{{ request('status')==$val ? 'var(--rose-deep)' : 'white' }};
            color:{{ request('status')==$val ? 'white' : 'var(--ink-soft)' }};">{{ $label }}</a>
  @endforeach
</div>

<div class="table-wrap">
  <table class="data-table">
    <thead>
      <tr>
        <th>ID Pesanan</th>
        <th>Pembeli</th>
        <th>Total</th>
        <th>Pembayaran</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Ubah Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse($orders as $order)
      <tr>
        <td style="font-weight:500; color:var(--rose-deep);">{{ $order->order_number }}</td>
        <td>{{ $order->user->name ?? '-' }}</td>
        <td style="color:var(--rose-deep); font-weight:500;">Rp {{ number_format($order->total_price,0,',','.') }}</td>
        <td style="color:var(--ink-muted);">{{ $order->payment_method }}</td>
        <td style="color:var(--ink-muted);">{{ $order->created_at->format('d M Y') }}</td>
        <td><span class="badge {{ $order->status_color }}">{{ $order->status_label }}</span></td>
        <td>
          <form action="{{ route('admin.orders.update', $order) }}" method="POST">
            @csrf @method('PUT')
            <select name="status" onchange="this.form.submit()"
                    style="border:1px solid var(--rose-light); border-radius:8px; padding:4px 8px; font-size:0.78rem; background:white; cursor:pointer; outline:none;">
              <option value="pending"    {{ $order->status=='pending'    ? 'selected' : '' }}>Pending</option>
              <option value="proses"     {{ $order->status=='proses'     ? 'selected' : '' }}>Diproses</option>
              <option value="dikirim"    {{ $order->status=='dikirim'    ? 'selected' : '' }}>Dikirim</option>
              <option value="selesai"    {{ $order->status=='selesai'    ? 'selected' : '' }}>Selesai</option>
              <option value="dibatalkan" {{ $order->status=='dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="7" style="text-align:center; padding:40px; color:var(--ink-muted);">Belum ada transaksi.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>
<div class="pagination">{{ $orders->withQueryString()->links() }}</div>
@endsection