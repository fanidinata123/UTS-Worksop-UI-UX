@extends('layouts.admin')
@section('title', isset($user->id) ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('page-title', isset($user->id) ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('content')
<p class="page-title">{{ isset($user->id) ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}</p>
<a href="{{ route('admin.users.index') }}" style="font-size:0.82rem; color:var(--rose-deep); display:inline-flex; align-items:center; gap:4px; margin-bottom:20px; text-decoration:none;">&larr; Kembali ke daftar</a>

<div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:24px; max-width:520px;">

  {{-- Avatar preview --}}
  @if(isset($user->id))
  <div style="display:flex; align-items:center; gap:14px; margin-bottom:24px; padding-bottom:20px; border-bottom:1px solid var(--rose-light);">
    <div style="width:56px; height:56px; border-radius:50%; background:{{ ['#C06888','#7AADCC','#9A8ABB','#5DCAA5','#EF9F27'][$user->id % 5] }}; display:flex; align-items:center; justify-content:center; color:white; font-weight:600; font-size:1.1rem;">
      {{ strtoupper(substr($user->name, 0, 2)) }}
    </div>
    <div>
      <p style="font-weight:500; color:var(--ink);">{{ $user->name }}</p>
      <p style="font-size:0.8rem; color:var(--ink-muted);">{{ $user->email }}</p>
    </div>
  </div>
  @endif

  <form action="{{ isset($user->id) ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST">
    @csrf
    @if(isset($user->id)) @method('PUT') @endif

    @if($errors->any())
      <div class="alert alert-error" style="margin-bottom:16px;"><i class="ti ti-alert-circle"></i> {{ $errors->first() }}</div>
    @endif

    <div class="form-group">
      <label class="form-label">Nama Lengkap *</label>
      <input type="text" name="name" class="form-control"
             value="{{ old('name', $user->name ?? '') }}" required>
    </div>

    <div class="form-group">
      <label class="form-label">Email *</label>
      <input type="email" name="email" class="form-control"
             value="{{ old('email', $user->email ?? '') }}" required>
    </div>

    <div class="form-group">
      <label class="form-label">Role *</label>
      <select name="role" class="form-control" required>
        <option value="user"  {{ old('role', $user->role ?? 'user') == 'user'  ? 'selected' : '' }}>User</option>
        <option value="admin" {{ old('role', $user->role ?? '') == 'admin' ? 'selected' : '' }}>Admin</option>
      </select>
    </div>

    <div class="form-group">
      <label class="form-label">
        {{ isset($user->id) ? 'Password Baru' : 'Password *' }}
      </label>
      <input type="password" name="password" class="form-control"
             placeholder="{{ isset($user->id) ? 'Kosongkan jika tidak ingin mengubah password' : 'Minimal 6 karakter' }}"
             {{ isset($user->id) ? '' : 'required' }}>
    </div>

    <div class="form-group">
      <label class="form-label">Konfirmasi Password</label>
      <input type="password" name="password_confirmation" class="form-control"
             placeholder="Ulangi password">
    </div>

    <div style="display:flex; gap:10px; margin-top:8px;">
      <button type="submit" class="btn btn-rose">
        <i class="ti ti-check"></i> {{ isset($user->id) ? 'Simpan Perubahan' : 'Tambah Pengguna' }}
      </button>
      <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>
@endsection