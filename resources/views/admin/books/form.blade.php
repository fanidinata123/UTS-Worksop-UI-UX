@extends('layouts.admin')
@section('title', isset($book->id) ? 'Edit Buku' : 'Tambah Buku')
@section('page-title', isset($book->id) ? 'Edit Buku' : 'Tambah Buku')
@section('content')
<p class="page-title">{{ isset($book->id) ? 'Edit Buku' : 'Tambah Buku Baru' }}</p>
<a href="{{ route('admin.books.index') }}" style="font-size:0.82rem; color:var(--rose-deep); display:inline-flex; align-items:center; gap:4px; margin-bottom:20px; text-decoration:none;">&larr; Kembali ke daftar</a>

<div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:24px; max-width:760px;">
  <form action="{{ isset($book->id) ? route('admin.books.update', $book) : route('admin.books.store') }}"
        method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($book->id)) @method('PUT') @endif
    @if($errors->any())
      <div class="alert alert-error" style="margin-bottom:16px;"><i class="ti ti-alert-circle"></i> {{ $errors->first() }}</div>
    @endif
    @if(session('success'))
      <div class="alert alert-success" style="margin-bottom:16px;"><i class="ti ti-check"></i> {{ session('success') }}</div>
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
        <label class="form-label">Warna Cover (fallback)</label>
        <input type="color" name="cover_color" value="{{ old('cover_color', $book->cover_color ?? '#C06888') }}"
               style="width:100%; height:40px; border:1.5px solid var(--rose-light); border-radius:8px; cursor:pointer; padding:2px;">
      </div>

      {{-- COVER IMAGE --}}
      <div class="form-group" style="grid-column:1/-1;">
        <label class="form-label">Foto Cover Buku</label>
        @if(isset($book->id) && $book->cover_image)
          <div style="margin-bottom:12px;">
            <p style="font-size:0.75rem; color:var(--ink-muted); margin-bottom:6px;">Cover saat ini:</p>
            <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}"
                 style="height:120px; border-radius:8px; object-fit:cover; border:1px solid var(--rose-light);">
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
                 value="{{ old('cover_url', (isset($book->cover_image) && str_starts_with($book->cover_image ?? '', 'http')) ? $book->cover_image : '') }}"
                 placeholder="Paste URL gambar, misal: https://...jpg"
                 oninput="previewUrl(this.value)">
          <p style="font-size:0.72rem; color:var(--ink-muted); margin-top:4px;">Klik kanan gambar → "Buka gambar di tab baru" → copy URL dari address bar</p>
          <div id="url-preview" style="margin-top:8px; display:none;">
            <img id="url-preview-img" src="" style="height:100px; border-radius:8px; object-fit:cover; border:1px solid var(--rose-light);">
          </div>
        </div>
        <div id="input-file" style="display:none;">
          <input type="file" name="cover_file" class="form-control" accept="image/*" onchange="previewFile(this)" style="padding:8px;">
          <p style="font-size:0.72rem; color:var(--ink-muted); margin-top:4px;">Format: JPG, PNG, WEBP. Maks 2MB.</p>
          <div id="file-preview" style="margin-top:8px; display:none;">
            <img id="file-preview-img" src="" style="height:100px; border-radius:8px; object-fit:cover; border:1px solid var(--rose-light);">
          </div>
        </div>
      </div>

      {{-- DESKRIPSI SINGKAT --}}
      <div class="form-group" style="grid-column:1/-1;">
        <label class="form-label">Deskripsi Singkat</label>
        <textarea name="description" class="form-control" rows="3"
                  placeholder="Ringkasan singkat buku, 1-2 kalimat...">{{ old('description', $book->description ?? '') }}</textarea>
      </div>

      {{-- DETAIL PARAGRAF --}}
      <div class="form-group" style="grid-column:1/-1;">
        <label class="form-label">Detail Buku (Paragraf Lengkap)</label>
        <textarea name="detail" class="form-control" rows="8"
                  placeholder="Ceritakan lebih lengkap tentang isi buku ini — tema, keunggulan, untuk siapa buku ini cocok, kenapa wajib dibaca, dsb. Tulis dalam beberapa paragraf.">{{ old('detail', $book->detail ?? '') }}</textarea>
        <p style="font-size:0.72rem; color:var(--ink-muted); margin-top:4px;">Akan ditampilkan di tab "Detail Buku" pada halaman produk.</p>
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

<script>
function switchTab(tab) {
  const isUrl = tab === 'url';
  document.getElementById('input-url').style.display  = isUrl ? 'block' : 'none';
  document.getElementById('input-file').style.display = isUrl ? 'none'  : 'block';
  document.getElementById('tab-url').style.cssText  = isUrl  ? 'padding:6px 16px;border-radius:20px;font-size:0.78rem;border:1.5px solid var(--rose-deep);background:var(--rose-deep);color:white;cursor:pointer;' : 'padding:6px 16px;border-radius:20px;font-size:0.78rem;border:1.5px solid var(--rose-light);background:white;color:var(--ink-soft);cursor:pointer;';
  document.getElementById('tab-file').style.cssText = !isUrl ? 'padding:6px 16px;border-radius:20px;font-size:0.78rem;border:1.5px solid var(--rose-deep);background:var(--rose-deep);color:white;cursor:pointer;' : 'padding:6px 16px;border-radius:20px;font-size:0.78rem;border:1.5px solid var(--rose-light);background:white;color:var(--ink-soft);cursor:pointer;';
  if (isUrl) { const f = document.querySelector('[name=cover_file]'); if(f) f.value = ''; }
  else        { const u = document.querySelector('[name=cover_url]');  if(u) u.value = ''; }
}
function previewUrl(val) {
  const preview = document.getElementById('url-preview');
  const img = document.getElementById('url-preview-img');
  if (val.startsWith('http')) { img.src = val; preview.style.display = 'block'; }
  else { preview.style.display = 'none'; }
}
function previewFile(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('file-preview-img').src = e.target.result;
      document.getElementById('file-preview').style.display = 'block';
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
@endsection