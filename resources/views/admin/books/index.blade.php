@extends('layouts.admin')
@section('title','Kelola Produk')
@section('page-title','Kelola Produk')
@section('topbar-actions')
  <a href="{{ route('admin.books.create') }}" class="btn btn-rose btn-sm"><i class="ti ti-plus"></i> Tambah Buku</a>
@endsection
@section('content')
<p class="page-title">Kelola Produk</p>
<p class="page-subtitle">Tambah, edit, atau hapus buku dari katalog</p>

<form method="GET" style="display:flex; gap:10px; margin-bottom:18px; flex-wrap:wrap;">
  <div style="display:flex; align-items:center; gap:8px; background:white; border:1px solid var(--rose-light); border-radius:20px; padding:8px 14px; flex:1; min-width:200px;">
    <i class="ti ti-search" style="color:var(--ink-muted);"></i>
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari buku..." onchange="this.form.submit()"
           style="border:none; outline:none; font-size:0.82rem; background:transparent; flex:1;">
  </div>
  <select name="genre" class="form-control" style="width:auto; padding:8px 14px; border-radius:20px;" onchange="this.form.submit()">
    <option value="">Semua Genre</option>
    @foreach($genres as $g)
      <option value="{{ $g }}" {{ request('genre')==$g?'selected':'' }}>{{ $g }}</option>
    @endforeach
  </select>
</form>

<div class="table-wrap">
  <table class="data-table">
    <thead>
      <tr><th>Cover</th><th>Judul</th><th>Penulis</th><th>Genre</th><th>Harga</th><th>Terjual</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      @forelse($books as $book)
      <tr>
        <td><div style="width:34px; height:44px; border-radius:4px; background:{{ $book->cover_color }}; display:flex; align-items:center; justify-content:center; color:rgba(255,255,255,0.8);"><i class="ti ti-book"></i></div></td>
        <td style="font-weight:500; color:var(--ink); max-width:180px;">{{ $book->title }}</td>
        <td style="color:var(--ink-muted);">{{ $book->author }}</td>
        <td><span class="badge badge-sky">{{ $book->genre }}</span></td>
        <td style="color:var(--rose-deep); font-weight:500;">Rp {{ number_format($book->price,0,',','.') }}</td>
        <td>{{ number_format($book->sold,0,',','.') }}</td>
        <td><span class="badge {{ $book->is_active ? 'badge-green' : 'badge-red' }}">{{ $book->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
        <td>
          <div style="display:flex; gap:5px;">
            <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-outline btn-sm" style="padding:4px 10px;"><i class="ti ti-edit"></i></a>
            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm" style="padding:4px 10px;"><i class="ti ti-trash"></i></button>
            </form>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="8" style="text-align:center; padding:40px; color:var(--ink-muted);">Belum ada buku.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
<div class="pagination">{{ $books->withQueryString()->links() }}</div>
@endsection