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
        <td>
          <div style="width:34px; height:44px; border-radius:4px; background:{{ $book->cover_color }}; overflow:hidden; position:relative; flex-shrink:0;">
            @if($book->cover_image)
              <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}"
                   style="width:100%; height:100%; object-fit:cover; display:block;">
            @else
              <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:rgba(255,255,255,0.8);">
                <i class="ti ti-book"></i>
              </div>
            @endif
          </div>
        </td>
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

{{-- Custom pagination --}}
@if($books->hasPages())
<div style="display:flex; align-items:center; justify-content:space-between; margin-top:16px; flex-wrap:wrap; gap:10px;">
  <p style="font-size:0.78rem; color:var(--ink-muted);">
    Menampilkan {{ $books->firstItem() }}–{{ $books->lastItem() }} dari {{ $books->total() }} buku
  </p>
  <div style="display:flex; gap:6px; align-items:center;">
    @if($books->onFirstPage())
      <span style="padding:6px 12px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-muted); font-size:0.78rem; opacity:0.5; cursor:not-allowed;">← Prev</span>
    @else
      <a href="{{ $books->withQueryString()->previousPageUrl() }}"
         style="padding:6px 12px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-soft); font-size:0.78rem; background:white; text-decoration:none;">← Prev</a>
    @endif

    @foreach($books->withQueryString()->getUrlRange(1, $books->lastPage()) as $page => $url)
      @if($page == $books->currentPage())
        <span style="padding:6px 12px; border-radius:20px; background:var(--rose-deep); color:white; font-size:0.78rem; font-weight:600; min-width:32px; text-align:center;">{{ $page }}</span>
      @else
        <a href="{{ $url }}"
           style="padding:6px 12px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-soft); font-size:0.78rem; background:white; min-width:32px; text-align:center; text-decoration:none;">{{ $page }}</a>
      @endif
    @endforeach

    @if($books->hasMorePages())
      <a href="{{ $books->withQueryString()->nextPageUrl() }}"
         style="padding:6px 12px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-soft); font-size:0.78rem; background:white; text-decoration:none;">Next →</a>
    @else
      <span style="padding:6px 12px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-muted); font-size:0.78rem; opacity:0.5; cursor:not-allowed;">Next →</span>
    @endif
  </div>
</div>
@endif
@endsection