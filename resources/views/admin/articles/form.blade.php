@extends('layouts.admin')
@section('title', isset($article->id) ? 'Edit Artikel' : 'Tambah Artikel')
@section('page-title', isset($article->id) ? 'Edit Artikel' : 'Tambah Artikel')
@section('content')
<p class="page-title">{{ isset($article->id) ? 'Edit Artikel' : 'Tambah Artikel Baru' }}</p>
<a href="{{ route('admin.articles.index') }}" style="font-size:0.82rem; color:var(--rose-deep); display:inline-flex; align-items:center; gap:4px; margin-bottom:20px; text-decoration:none;">&larr; Kembali ke daftar</a>

<div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:24px; max-width:760px;">
  <form action="{{ isset($article->id) ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
        method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($article->id)) @method('PUT') @endif
    @if($errors->any())
      <div class="alert alert-error" style="margin-bottom:16px;"><i class="ti ti-alert-circle"></i> {{ $errors->first() }}</div>
    @endif

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
      <div class="form-group" style="grid-column:1/-1;">
        <label class="form-label">Judul Artikel *</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $article->title ?? '') }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Kategori *</label>
        <select name="category" class="form-control" required>
          @foreach(['Rekomendasi','Tips','Edukasi','Review','Opini'] as $cat)
            <option value="{{ $cat }}" {{ old('category', $article->category ?? '') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Penulis</label>
        <input type="text" name="author" class="form-control" value="{{ old('author', $article->author ?? 'Tim Novella') }}">
      </div>
      <div class="form-group">
        <label class="form-label">Warna Cover (fallback)</label>
        <input type="color" name="cover_color" value="{{ old('cover_color', $article->cover_color ?? '#C06888') }}"
               style="width:100%; height:40px; border:1.5px solid var(--rose-light); border-radius:8px; cursor:pointer; padding:2px;">
      </div>

      {{-- COVER IMAGE --}}
      <div class="form-group" style="grid-column:1/-1;">
        <label class="form-label">Foto Cover Artikel</label>

        @if(isset($article->id) && $article->cover_image)
          <div style="margin-bottom:12px;">
            <p style="font-size:0.75rem; color:var(--ink-muted); margin-bottom:6px;">Cover saat ini:</p>
            <img src="{{ $article->cover_image_url }}" alt="{{ $article->title }}"
                 style="height:100px; border-radius:8px; object-fit:cover; border:1px solid var(--rose-light); width:180px;">
          </div>
        @endif

        <div style="display:flex; gap:8px; margin-bottom:12px;">
          <button type="button" onclick="switchTab('url')" id="tab-url"
            style="padding:6px 16px; border-radius:20px; font-size:0.78rem; border:1.5px solid var(--rose-deep); background:var(--rose-deep); color:white; cursor:pointer;">
            🔗 Paste URL
          </button>
          <button type="button" onclick="switchTab('file')" id="tab-file"
            style="padding:6px 16px; border-radius:20px; font-size:0.78rem; border:1.5px solid var(--rose-light); background:white; color:var(--ink-soft); cursor:pointer;">
            📁 Upload File
          </button>
        </div>

        <div id="input-url">
          <input type="url" name="cover_url" class="form-control"
                 value="{{ old('cover_url', (isset($article->cover_image) && str_starts_with($article->cover_image ?? '', 'http')) ? $article->cover_image : '') }}"
                 placeholder="Paste URL gambar, misal: https://...jpg"
                 oninput="previewUrl(this.value)">
          <p style="font-size:0.72rem; color:var(--ink-muted); margin-top:4px;">Klik kanan gambar di Google → "Buka gambar di tab baru" → copy URL-nya</p>
          <div id="url-preview" style="margin-top:8px; display:none;">
            <img id="url-preview-img" src="" style="height:100px; border-radius:8px; object-fit:cover; border:1px solid var(--rose-light); width:180px;">
          </div>
        </div>

        <div id="input-file" style="display:none;">
          <input type="file" name="cover_file" class="form-control" accept="image/*"
                 onchange="previewFile(this)" style="padding:8px;">
          <p style="font-size:0.72rem; color:var(--ink-muted); margin-top:4px;">Format: JPG, PNG, WEBP. Maks 2MB.</p>
          <div id="file-preview" style="margin-top:8px; display:none;">
            <img id="file-preview-img" src="" style="height:100px; border-radius:8px; object-fit:cover; border:1px solid var(--rose-light); width:180px;">
          </div>
        </div>
      </div>

      <div class="form-group" style="grid-column:1/-1;">
        <label class="form-label">Ringkasan (Excerpt) *</label>
        <textarea name="excerpt" class="form-control" rows="2" required>{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
      </div>
      <div class="form-group" style="grid-column:1/-1;">
        <label class="form-label">Konten Artikel *</label>
        <textarea name="content" class="form-control" rows="12" required>{{ old('content', $article->content ?? '') }}</textarea>
        <p style="font-size:0.72rem; color:var(--ink-muted); margin-top:4px;">Mendukung HTML: &lt;h2&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;strong&gt;, dst.</p>
      </div>

      @if(isset($article->id))
      <div class="form-group">
        <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
          <input type="checkbox" name="is_published" value="1" {{ ($article->is_published ?? true) ? 'checked' : '' }} style="accent-color:var(--rose-deep);">
          <span class="form-label" style="margin:0;">Publikasikan artikel</span>
        </label>
      </div>
      @endif
    </div>

    <div style="display:flex; gap:10px; margin-top:8px;">
      <button type="submit" class="btn btn-rose"><i class="ti ti-check"></i> {{ isset($article->id) ? 'Simpan Perubahan' : 'Tambah Artikel' }}</button>
      <a href="{{ route('admin.articles.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

<script>
function switchTab(tab) {
  const isUrl = tab === 'url';
  document.getElementById('input-url').style.display  = isUrl ? 'block' : 'none';
  document.getElementById('input-file').style.display = isUrl ? 'none'  : 'block';
  document.getElementById('tab-url').style.background   = isUrl ? 'var(--rose-deep)' : 'white';
  document.getElementById('tab-url').style.color        = isUrl ? 'white' : 'var(--ink-soft)';
  document.getElementById('tab-url').style.borderColor  = isUrl ? 'var(--rose-deep)' : 'var(--rose-light)';
  document.getElementById('tab-file').style.background  = isUrl ? 'white' : 'var(--rose-deep)';
  document.getElementById('tab-file').style.color       = isUrl ? 'var(--ink-soft)' : 'white';
  document.getElementById('tab-file').style.borderColor = isUrl ? 'var(--rose-light)' : 'var(--rose-deep)';
  if (isUrl) document.querySelector('[name=cover_file]').value = '';
  else       document.querySelector('[name=cover_url]').value  = '';
}
function previewUrl(val) {
  const preview = document.getElementById('url-preview');
  const img     = document.getElementById('url-preview-img');
  if (val.startsWith('http')) { img.src = val; preview.style.display = 'block'; }
  else { preview.style.display = 'none'; }
}
function previewFile(input) {
  const preview = document.getElementById('file-preview');
  const img     = document.getElementById('file-preview-img');
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => { img.src = e.target.result; preview.style.display = 'block'; };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
@endsection