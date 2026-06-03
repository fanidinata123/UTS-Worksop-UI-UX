@extends('layouts.admin')
@section('title', isset($article->id) ? 'Edit Artikel' : 'Tambah Artikel')
@section('page-title', isset($article->id) ? 'Edit Artikel' : 'Tambah Artikel')
@section('content')
<p class="page-title">{{ isset($article->id) ? 'Edit Artikel' : 'Tambah Artikel Baru' }}</p>
<a href="{{ route('admin.articles.index') }}" style="font-size:0.82rem; color:var(--rose-deep); margin-bottom:20px; display:inline-block; text-decoration:none;">&larr; Kembali</a>

<div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:24px; max-width:680px;">
  <form action="{{ isset($article->id) ? route('admin.articles.update', $article) : route('admin.articles.store') }}" method="POST">
    @csrf
    @if(isset($article->id)) @method('PUT') @endif

    <div class="form-group">
      <label class="form-label">Judul *</label>
      <input type="text" name="title" class="form-control" value="{{ old('title', $article->title ?? '') }}" required>
    </div>
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
      <div class="form-group">
        <label class="form-label">Kategori *</label>
        <select name="category" class="form-control" required>
          @foreach(['Rekomendasi','Review','Tips','Edukasi','Opini'] as $c)
            <option value="{{ $c }}" {{ old('category', $article->category ?? '') == $c ? 'selected' : '' }}>{{ $c }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Penulis</label>
        <input type="text" name="author" class="form-control" value="{{ old('author', $article->author ?? 'Tim Novella') }}">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Warna Cover</label>
      <input type="color" name="cover_color" value="{{ old('cover_color', $article->cover_color ?? '#C06888') }}"
             style="width:100%; height:40px; border:1.5px solid var(--rose-light); border-radius:8px; cursor:pointer; padding:2px;">
    </div>
    <div class="form-group">
      <label class="form-label">Ringkasan *</label>
      <textarea name="excerpt" class="form-control" rows="2" required>{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
    </div>
    <div class="form-group">
      <label class="form-label">Konten Lengkap *</label>
      <textarea name="content" class="form-control" rows="8" required>{{ old('content', $article->content ?? '') }}</textarea>
      <p style="font-size:0.72rem; color:var(--ink-muted); margin-top:4px;">Mendukung HTML dasar: &lt;h2&gt;, &lt;p&gt;, &lt;strong&gt;, &lt;em&gt;</p>
    </div>
    @if(isset($article->id))
    <div class="form-group">
      <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
        <input type="checkbox" name="is_published" value="1" {{ ($article->is_published ?? true) ? 'checked' : '' }} style="accent-color:var(--rose-deep);">
        <span class="form-label" style="margin:0;">Publikasikan artikel</span>
      </label>
    </div>
    @endif
    <div style="display:flex; gap:10px;">
      <button type="submit" class="btn btn-rose"><i class="ti ti-check"></i> Simpan</button>
      <a href="{{ route('admin.articles.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>
@endsection