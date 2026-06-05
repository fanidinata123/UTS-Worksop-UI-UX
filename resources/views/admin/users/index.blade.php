@extends('layouts.admin')
@section('title','Kelola Pengguna')
@section('page-title','Kelola Pengguna')
@section('topbar-actions')
  <a href="{{ route('admin.users.create') }}" class="btn btn-rose btn-sm"><i class="ti ti-plus"></i> Tambah Pengguna</a>
@endsection
@section('content')
<p class="page-title">Kelola Pengguna</p>
<p class="page-subtitle">Daftar semua pengguna terdaftar di Novella</p>

{{-- STAT CARDS --}}
<div style="display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin-bottom:20px;">
  <div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:16px 20px; display:flex; align-items:center; gap:14px;">
    <div style="width:40px; height:40px; border-radius:10px; background:var(--rose-light); display:flex; align-items:center; justify-content:center; color:var(--rose-deep); font-size:1.1rem;"><i class="ti ti-users"></i></div>
    <div><p style="font-size:0.72rem; color:var(--ink-muted);">Total Pengguna</p><p style="font-size:1.4rem; font-weight:600; font-family:var(--font-head);">{{ $totalUsers }}</p></div>
  </div>
  <div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:16px 20px; display:flex; align-items:center; gap:14px;">
    <div style="width:40px; height:40px; border-radius:10px; background:var(--sky-light); display:flex; align-items:center; justify-content:center; color:var(--sky-deep); font-size:1.1rem;"><i class="ti ti-user-check"></i></div>
    <div><p style="font-size:0.72rem; color:var(--ink-muted);">User Aktif</p><p style="font-size:1.4rem; font-weight:600; font-family:var(--font-head);">{{ $totalActive }}</p></div>
  </div>
  <div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:16px 20px; display:flex; align-items:center; gap:14px;">
    <div style="width:40px; height:40px; border-radius:10px; background:#FEF3CD; display:flex; align-items:center; justify-content:center; color:#856404; font-size:1.1rem;"><i class="ti ti-shield"></i></div>
    <div><p style="font-size:0.72rem; color:var(--ink-muted);">Admin</p><p style="font-size:1.4rem; font-weight:600; font-family:var(--font-head);">{{ $totalAdmin }}</p></div>
  </div>
</div>

{{-- SEARCH --}}
<form method="GET" style="margin-bottom:18px;">
  <div style="display:flex; align-items:center; gap:8px; background:white; border:1px solid var(--rose-light); border-radius:20px; padding:8px 14px; max-width:360px;">
    <i class="ti ti-search" style="color:var(--ink-muted);"></i>
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..."
           onchange="this.form.submit()"
           style="border:none; outline:none; font-size:0.82rem; background:transparent; flex:1;">
  </div>
</form>

@if(session('success'))
  <div class="alert alert-success" style="margin-bottom:14px;"><i class="ti ti-check"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="alert alert-error" style="margin-bottom:14px;"><i class="ti ti-alert-circle"></i> {{ session('error') }}</div>
@endif

<div class="table-wrap">
  <table class="data-table">
    <thead>
      <tr><th>Avatar</th><th>Nama</th><th>Email</th><th>Role</th><th>Bergabung</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      @forelse($users as $user)
      <tr>
        <td>
          <div style="width:38px; height:38px; border-radius:50%; background:{{ ['#C06888','#7AADCC','#9A8ABB','#5DCAA5','#EF9F27'][$user->id % 5] }}; display:flex; align-items:center; justify-content:center; color:white; font-weight:600; font-size:0.82rem;">
            {{ strtoupper(substr($user->name, 0, 2)) }}
          </div>
        </td>
        <td style="font-weight:500; color:var(--ink);">{{ $user->name }}</td>
        <td style="color:var(--ink-muted);">{{ $user->email }}</td>
        <td>
          <span class="badge {{ $user->role === 'admin' ? 'badge-ink' : 'badge-sky' }}">{{ $user->role }}</span>
        </td>
        <td style="color:var(--ink-muted); font-size:0.8rem;">{{ $user->created_at->format('d M Y') }}</td>
        <td>
          <div style="display:flex; gap:5px;">
            <a href="{{ route('admin.users.edit', $user) }}"
               class="btn btn-outline btn-sm" style="padding:4px 10px;">
              <i class="ti ti-edit"></i>
            </a>
            @if(!$user->isAdmin())
            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                  onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm" style="padding:4px 10px;">
                <i class="ti ti-trash"></i>
              </button>
            </form>
            @else
              <span style="font-size:0.75rem; color:var(--ink-muted); padding:4px 8px;">Protected</span>
            @endif
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="6" style="text-align:center; padding:40px; color:var(--ink-muted);">Belum ada pengguna.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@if($users->hasPages())
<div style="display:flex; align-items:center; justify-content:space-between; margin-top:16px; flex-wrap:wrap; gap:10px;">
  <p style="font-size:0.78rem; color:var(--ink-muted);">
    Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} pengguna
  </p>
  <div style="display:flex; gap:6px; align-items:center;">
    @if($users->onFirstPage())
      <span style="padding:6px 12px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-muted); font-size:0.78rem; opacity:0.5; cursor:not-allowed;">← Prev</span>
    @else
      <a href="{{ $users->withQueryString()->previousPageUrl() }}"
         style="padding:6px 12px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-soft); font-size:0.78rem; background:white; text-decoration:none;">← Prev</a>
    @endif
    @foreach($users->withQueryString()->getUrlRange(1, $users->lastPage()) as $page => $url)
      @if($page == $users->currentPage())
        <span style="padding:6px 12px; border-radius:20px; background:var(--rose-deep); color:white; font-size:0.78rem; font-weight:600; min-width:32px; text-align:center;">{{ $page }}</span>
      @else
        <a href="{{ $url }}" style="padding:6px 12px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-soft); font-size:0.78rem; background:white; min-width:32px; text-align:center; text-decoration:none;">{{ $page }}</a>
      @endif
    @endforeach
    @if($users->hasMorePages())
      <a href="{{ $users->withQueryString()->nextPageUrl() }}"
         style="padding:6px 12px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-soft); font-size:0.78rem; background:white; text-decoration:none;">Next →</a>
    @else
      <span style="padding:6px 12px; border-radius:20px; border:1.5px solid var(--rose-light); color:var(--ink-muted); font-size:0.78rem; opacity:0.5; cursor:not-allowed;">Next →</span>
    @endif
  </div>
</div>
@endif
@endsection