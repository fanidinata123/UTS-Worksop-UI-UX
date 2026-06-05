@extends('layouts.admin')
@section('title','Kelola Artikel')
@section('page-title','Kelola Artikel')
@section('topbar-actions')
  <a href="{{ route('admin.articles.create') }}" class="btn btn-rose btn-sm"><i class="ti ti-plus"></i> Tambah Artikel</a>
@endsection
@section('content')
<p class="page-title">Kelola Artikel</p>
<p class="page-subtitle">Tambah, edit, atau hapus artikel blog</p>

<div class="table-wrap">
  <table class="data-table">
    <thead>
      <tr><th>Cover</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      @forelse($articles as $article)
      <tr>
        <td>
          {{-- Pakai cover_image_url — otomatis ambil dari Unsplash kalau belum upload --}}
          <div style="width:60px; height:40px; border-radius:6px; background:{{ $article->cover_color }}; overflow:hidden; position:relative; flex-shrink:0;">
            <img src="{{ $article->cover_image_url }}" alt="{{ $article->title }}"
                 style="width:100%; height:100%; object-fit:cover; display:block;"
                 onerror="this.style.display='none'">
          </div>
        </td>
        <td style="font-weight:500; color:var(--ink); max-width:220px;">{{ Str::limit($article->title, 50) }}</td>
        <td><span class="badge badge-sky">{{ $article->category }}</span></td>
        <td style="color:var(--ink-muted);">{{ $article->author ?? 'Tim Novella' }}</td>
        <td><span class="badge {{ $article->is_published ? 'badge-green' : 'badge-amber' }}">{{ $article->is_published ? 'Dipublikasi' : 'Draft' }}</span></td>
        <td style="color:var(--ink-muted); font-size:0.8rem;">{{ $article->created_at->format('d M Y') }}</td>
        <td>
          <div style="display:flex; gap:5px;">
            <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-outline btn-sm" style="padding:4px 10px;"><i class="ti ti-edit"></i></a>
            <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm" style="padding:4px 10px;"><i class="ti ti-trash"></i></button>
            </form>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="7" style="text-align:center; padding:40px; color:var(--ink-muted);">Belum ada artikel.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@if($articles->hasPages())
<div style="display:flex; align-items:center; justify-content:space-between; margin-top:16px; flex-wrap:wrap; gap:10px;">
  <p style="font-size:0.78rem; color:var(--ink-muted);">
    Menampilkan {{ $articles->firstItem() }}–{{ $articles->lastItem() }} dari {{ $articles->total() }} artikel
  </p>
  <div style="display:flex; gap:6px; align-items:center;">
    @if($articles->onFirstPage())
      <span style="padding:6px 12px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-muted); font-size:0.78rem; opacity:0.5; cursor:not-allowed;">← Prev</span>
    @else
      <a href="{{ $articles->withQueryString()->previousPageUrl() }}"
         style="padding:6px 12px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-soft); font-size:0.78rem; background:white; text-decoration:none;">← Prev</a>
    @endif
    @foreach($articles->withQueryString()->getUrlRange(1, $articles->lastPage()) as $page => $url)
      @if($page == $articles->currentPage())
        <span style="padding:6px 12px; border-radius:20px; background:var(--rose-deep); color:white; font-size:0.78rem; font-weight:600; min-width:32px; text-align:center;">{{ $page }}</span>
      @else
        <a href="{{ $url }}" style="padding:6px 12px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-soft); font-size:0.78rem; background:white; min-width:32px; text-align:center; text-decoration:none;">{{ $page }}</a>
      @endif
    @endforeach
    @if($articles->hasMorePages())
      <a href="{{ $articles->withQueryString()->nextPageUrl() }}"
         style="padding:6px 12px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-soft); font-size:0.78rem; background:white; text-decoration:none;">Next →</a>
    @else
      <span style="padding:6px 12px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-muted); font-size:0.78rem; opacity:0.5; cursor:not-allowed;">Next →</span>
    @endif
  </div>
</div>
@endif
@endsection