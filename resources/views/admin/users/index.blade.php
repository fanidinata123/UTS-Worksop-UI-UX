@extends('layouts.admin')
@section('title','Kelola Pengguna')
@section('page-title','Kelola Pengguna')
@section('content')
<p class="page-title">Kelola Pengguna</p>
<p class="page-subtitle">Daftar semua pengguna terdaftar di Novella</p>

<div class="stat-grid" style="margin-bottom:20px;">
  <div class="stat-card">
    <div class="stat-icon rose" style="float:right;"><i class="ti ti-users"></i></div>
    <p class="stat-label">Total Pengguna</p>
    <p class="stat-value">{{ $users->total() }}</p>
  </div>
  <div class="stat-card">
    <div class="stat-icon sky" style="float:right;"><i class="ti ti-user-check"></i></div>
    <p class="stat-label">User Aktif</p>
    <p class="stat-value">{{ $users->where('role','user')->count() }}</p>
  </div>
  <div class="stat-card">
    <div class="stat-icon amber" style="float:right;"><i class="ti ti-shield"></i></div>
    <p class="stat-label">Admin</p>
    <p class="stat-value">{{ $users->where('role','admin')->count() }}</p>
  </div>
</div>

<form method="GET" style="margin-bottom:16px;">
  <div style="display:flex; align-items:center; gap:8px; background:white; border:1px solid var(--rose-light); border-radius:20px; padding:8px 14px; max-width:300px;">
    <i class="ti ti-search" style="color:var(--ink-muted);"></i>
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..."
           style="border:none; outline:none; font-size:0.82rem; background:transparent; flex:1;"
           onchange="this.form.submit()">
  </div>
</form>

<div class="table-wrap">
  <table class="data-table">
    <thead>
      <tr>
        <th>Avatar</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Role</th>
        <th>Bergabung</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @php
        $avatarColors = ['#C06888','#7AADCC','#9A8ABB','#5DCAA5','#EF9F27','#E8A0B8'];
      @endphp
      @forelse($users as $i => $user)
      <tr>
        <td>
          <div style="width:36px; height:36px; border-radius:50%;
                      background:{{ $avatarColors[$i % count($avatarColors)] }};
                      display:flex; align-items:center; justify-content:center;
                      font-size:0.75rem; font-weight:600; color:white;">
            {{ strtoupper(substr($user->name, 0, 2)) }}
          </div>
        </td>
        <td style="font-weight:500; color:var(--ink);">{{ $user->name }}</td>
        <td style="color:var(--ink-muted);">{{ $user->email }}</td>
        <td>
          <span class="badge {{ $user->role === 'admin' ? 'badge-ink' : 'badge-rose' }}">
            {{ $user->role }}
          </span>
        </td>
        <td style="color:var(--ink-muted);">{{ $user->created_at->format('d M Y') }}</td>
        <td>
          @if(!$user->isAdmin())
          <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" style="padding:4px 10px;">
              <i class="ti ti-trash"></i>
            </button>
          </form>
          @else
          <span style="font-size:0.75rem; color:var(--ink-muted);">Protected</span>
          @endif
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="6" style="text-align:center; padding:40px; color:var(--ink-muted);">
          Tidak ada pengguna ditemukan.
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>
<div class="pagination">{{ $users->withQueryString()->links() }}</div>
@endsection