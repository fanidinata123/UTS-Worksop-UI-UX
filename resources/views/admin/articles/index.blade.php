@extends('layouts.admin')
@section('title','Kelola Artikel')
@section('page-title','Kelola Artikel')
@section('topbar-actions')
  <a href="{{ route('admin.articles.create') }}" class="btn btn-rose btn-sm"><i class="ti ti-plus"></i> Tambah Artikel</a>
@endsection
@section('content')
<p class="page-title">Kelola Artikel</p>
<p class="page-subtitle">Buat dan kelola konten blog Novella</p>
<div class="table-wrap">
  <table class="data-table">
    <thead>
      <tr><th>Cover</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      @forelse($articles as $article)
      <tr>
        <td><div style="width:48px; height:34px; border-radius:6px; background:{{ $article->cover_color }};"></div></td>
        <td style="font-weight:500; color:var(--ink); max-width:220px;">{{ Str::limit($article->title, 45) }}</td>
        <td><span class="badge badge-sky">{{ $article->category }}</span></td>
        <td style="color:var(--ink-muted);">{{ $article->author }}</td>
        <td style="color:var(--ink-muted);">{{ $article->created_at->format('d M Y') }}</td>
        <td><span class="badge {{ $article->is_published ? 'badge-green' : 'badge-red' }}">{{ $article->is_published ? 'Dipublikasi' : 'Draft' }}</span></td>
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
<div class="pagination">{{ $articles->links() }}</div>
@endsection