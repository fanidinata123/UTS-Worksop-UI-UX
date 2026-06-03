@extends('layouts.admin')
@section('title', isset($book->id) ? 'Edit Buku' : 'Tambah Buku')
@section('page-title', isset($book->id) ? 'Edit Buku' : 'Tambah Buku')
@section('content')
<p class="page-title">{{ isset($book->id) ? 'Edit Buku' : 'Tambah Buku Baru' }}</p>
<a href="{{ route('admin.books.index') }}" style="font-size:0.82rem; color:var(--rose-deep); display:inline-flex; align-items:center; gap:4px; margin-bottom:20px; text-decoration:none;">&larr; Kembali ke daftar</a>

<div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:24px; max-width:640px;">
  <form action="{{ isset($book->id) ? route('admin.books.update', $book) : route('admin.books.store') }}" method="POST">
    @csrf
    @if(isset($book->id)) @method('PUT') @endif
    @if($errors->any())
      <div class="alert alert-error" style="margin-bottom:16px;"><i class="ti ti-alert-circle"></i> {{ $errors->first() }}</div>
    @endif

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
      <div class="form-group" style="grid-column:1/-1;">
        <label class="form-label">Judul Buku *</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $book->title ?? '') }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Penulis *</label>
        <input type="text" name="author" class="form-control" value="{{ old('author', $book->author ?? '') }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Genre *</label>
        <select name="genre" class="form-control" required>
          @foreach(['Novel','Sastra','Self-Help','Roman','Finansial','Sains'] as $g)
            <option value="{{ $g }}" {{ old('genre', $book->genre ?? '') == $g ? 'selected' : '' }}>{{ $g }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Harga (Rp) *</label>
        <input type="number" name="price" class="form-control" value="{{ old('price', $book->price ?? '') }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Harga Asli (Rp)</label>
        <input type="number" name="original_price" class="form-control" value="{{ old('original_price', $book->original_price ?? '') }}" placeholder="Kosongkan jika tidak ada diskon">
      </div>
      <div class="form-group">
        <label class="form-label">Stok *</label>
        <input type="number" name="stock" class="form-control" value="{{ old('stock', $book->stock ?? 100) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Rating</label>
        <input type="number" name="rating" class="form-control" value="{{ old('rating', $book->rating ?? 4.5) }}" min="1" max="5" step="0.1">
      </div>
      <div class="form-group">
        <label class="form-label">Warna Cover</label>
        <input type="color" name="cover_color" value="{{ old('cover_color', $book->cover_color ?? '#C06888') }}"
               style="width:100%; height:40px; border:1.5px solid var(--rose-light); border-radius:8px; cursor:pointer; padding:2px;">
      </div>
      <div class="form-group" style="grid-column:1/-1;">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $book->description ?? '') }}</textarea>
      </div>
      @if(isset($book->id))
      <div class="form-group">
        <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
          <input type="checkbox" name="is_active" value="1" {{ ($book->is_active ?? true) ? 'checked' : '' }} style="accent-color:var(--rose-deep);">
          <span class="form-label" style="margin:0;">Aktif (tampil di katalog)</span>
        </label>
      </div>
      @endif
    </div>

    <div style="display:flex; gap:10px; margin-top:8px;">
      <button type="submit" class="btn btn-rose"><i class="ti ti-check"></i> {{ isset($book->id) ? 'Simpan Perubahan' : 'Tambah Buku' }}</button>
      <a href="{{ route('admin.books.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>
@endsection