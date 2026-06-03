<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title','Dashboard') — Novella Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    :root{--blush:#FDF0F5;--rose-light:#FADDE9;--rose:#F0A0BF;--rose-deep:#D4608A;--rose-dark:#A03060;--sky-light:#E5F2FA;--sky:#A8D4E8;--sky-deep:#6AAAD0;--ink:#2C2C3A;--ink-soft:#5A5A6E;--ink-muted:#9A8A9A;--linen:#F5EEF2;--white:#FFFFFF;--font-head:'Playfair Display',Georgia,serif;--font-body:'DM Sans',sans-serif;--radius-sm:8px;--radius-md:14px;--radius-lg:22px;--transition:all 0.25s ease;}
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:var(--font-body);background:#F5EEF2;color:var(--ink);-webkit-font-smoothing:antialiased;}
    a{text-decoration:none;color:inherit;transition:var(--transition);}
    button{cursor:pointer;font-family:var(--font-body);border:none;outline:none;}
    input,select,textarea{font-family:var(--font-body);outline:none;}
    h1,h2,h3,h4{font-family:var(--font-head);}

    .admin-wrapper{display:flex;min-height:100vh;}
    .sidebar{width:230px;min-height:100vh;background:var(--ink);position:fixed;top:0;left:0;display:flex;flex-direction:column;z-index:50;}
    .sidebar-logo{padding:20px 22px;border-bottom:1px solid rgba(255,255,255,0.08);font-family:var(--font-head);font-size:1.3rem;color:white;}
    .sidebar-logo span{color:var(--rose);}
    .sidebar-logo small{font-size:0.65rem;color:rgba(255,255,255,0.3);font-family:var(--font-body);display:block;}
    .sidebar-nav{padding:16px 0;flex:1;overflow-y:auto;}
    .sidebar-label{font-size:0.62rem;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:rgba(255,255,255,0.3);padding:0 22px;margin:14px 0 5px;}
    .sidebar-link{display:flex;align-items:center;gap:10px;padding:10px 22px;color:rgba(255,255,255,0.6);font-size:0.85rem;transition:var(--transition);border-left:3px solid transparent;text-decoration:none;}
    .sidebar-link i{font-size:1rem;width:18px;}
    .sidebar-link:hover{color:white;background:rgba(255,255,255,0.06);}
    .sidebar-link.active{color:white;background:rgba(240,160,191,0.12);border-left-color:var(--rose);}
    .admin-main{margin-left:230px;flex:1;min-height:100vh;}
    .admin-topbar{background:white;border-bottom:1px solid var(--rose-light);padding:0 28px;height:62px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;}
    .admin-content{padding:28px;}
    .page-title{font-size:1.4rem;font-weight:500;margin-bottom:4px;color:var(--ink);}
    .page-subtitle{font-size:0.82rem;color:var(--ink-muted);margin-bottom:24px;}

    .stat-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-bottom:24px;}
    .stat-card{background:white;border-radius:var(--radius-md);border:1px solid var(--rose-light);padding:18px 20px;}
    .stat-label{font-size:0.75rem;color:var(--ink-muted);margin-bottom:6px;}
    .stat-value{font-size:1.6rem;font-weight:500;color:var(--ink);font-family:var(--font-head);}
    .stat-change{font-size:0.72rem;margin-top:4px;color:var(--ink-muted);}
    .stat-change.up{color:#2D7A4F;}
    .stat-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1rem;float:right;}
    .stat-icon.rose{background:var(--rose-light);color:var(--rose-deep);}
    .stat-icon.sky{background:var(--sky-light);color:var(--sky-deep);}
    .stat-icon.green{background:#DFF0D8;color:#2D7A2D;}
    .stat-icon.amber{background:#FEF3CD;color:#856404;}

    .table-wrap{overflow-x:auto;border-radius:var(--radius-md);border:1px solid var(--rose-light);}
    table.data-table{width:100%;border-collapse:collapse;font-size:0.875rem;}
    table.data-table thead th{background:var(--rose-light);padding:11px 16px;text-align:left;font-weight:600;color:var(--rose-dark);font-size:0.7rem;letter-spacing:0.07em;text-transform:uppercase;white-space:nowrap;}
    table.data-table tbody tr{border-bottom:1px solid var(--linen);transition:var(--transition);}
    table.data-table tbody tr:last-child{border-bottom:none;}
    table.data-table tbody tr:hover{background:#FDF5F8;}
    table.data-table td{padding:11px 16px;color:var(--ink-soft);vertical-align:middle;}

    .badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:0.68rem;font-weight:600;}
    .badge-rose{background:var(--rose-light);color:var(--rose-dark);}
    .badge-sky{background:var(--sky-light);color:var(--sky-deep);}
    .badge-ink{background:var(--ink);color:white;}
    .badge-green{background:#DFF0D8;color:#2D6A2D;}
    .badge-amber{background:#FEF3CD;color:#856404;}
    .badge-red{background:#F8D7DA;color:#842029;}

    .btn{display:inline-flex;align-items:center;gap:6px;padding:8px 20px;border-radius:20px;font-size:0.82rem;font-weight:500;transition:var(--transition);cursor:pointer;border:1.5px solid transparent;}
    .btn-rose{background:var(--rose-deep);color:white;border-color:var(--rose-deep);}
    .btn-rose:hover{background:var(--rose-dark);}
    .btn-outline{background:transparent;color:var(--rose-deep);border-color:var(--rose);}
    .btn-outline:hover{background:var(--rose-light);}
    .btn-sky{background:var(--sky-deep);color:white;border-color:var(--sky-deep);}
    .btn-danger{background:#FCEBEB;color:#791F1F;border-color:#F09595;}
    .btn-danger:hover{background:#F8D7DA;}
    .btn-sm{padding:5px 12px;font-size:0.75rem;}
    .btn-full{width:100%;justify-content:center;}

    .form-group{margin-bottom:16px;}
    .form-label{display:block;font-size:0.82rem;font-weight:500;color:var(--ink);margin-bottom:6px;}
    .form-control{width:100%;padding:10px 14px;border:1.5px solid var(--rose-light);border-radius:var(--radius-sm);background:white;color:var(--ink);font-size:0.875rem;font-family:var(--font-body);transition:var(--transition);}
    .form-control:focus{border-color:var(--rose);box-shadow:0 0 0 3px rgba(240,160,191,0.2);outline:none;}

    .alert{padding:11px 16px;border-radius:var(--radius-sm);font-size:0.875rem;margin-bottom:16px;display:flex;align-items:center;gap:8px;}
    .alert-success{background:#DFF0D8;color:#155724;border:1px solid #C3E6CB;}
    .alert-error{background:#F8D7DA;color:#721C24;border:1px solid #F5C6CB;}

    .pagination{display:flex;gap:4px;flex-wrap:wrap;margin-top:16px;align-items:center;}
    .pagination a,.pagination span{min-width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:0.82rem;border:1px solid var(--rose-light);background:white;color:var(--ink-soft);padding:0 8px;}
    .pagination .active span{background:var(--rose-deep);border-color:var(--rose-deep);color:white;}

    @media(max-width:768px){.sidebar{transform:translateX(-100%);}.admin-main{margin-left:0;}.admin-content{padding:16px;}}
  </style>
  @yield('styles')
</head>
<body>
<div class="admin-wrapper">
  <aside class="sidebar">
    <div class="sidebar-logo">No<span>vella</span><small>Admin Panel</small></div>
    <nav class="sidebar-nav">
      <p class="sidebar-label">Utama</p>
      <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="ti ti-dashboard"></i> Dashboard</a>
      <p class="sidebar-label">Kelola</p>
      <a href="{{ route('admin.books.index') }}"    class="sidebar-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}"><i class="ti ti-books"></i> Produk</a>
      <a href="{{ route('admin.articles.index') }}" class="sidebar-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}"><i class="ti ti-article"></i> Artikel</a>
      <a href="{{ route('admin.users.index') }}"    class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="ti ti-users"></i> Pengguna</a>
      <a href="{{ route('admin.orders.index') }}"   class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i class="ti ti-receipt"></i> Transaksi</a>
      <p class="sidebar-label">Akun</p>
      <a href="{{ route('home') }}" class="sidebar-link" target="_blank"><i class="ti ti-home"></i> Lihat Toko</a>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="sidebar-link" style="width:100%;text-align:left;background:none;"><i class="ti ti-logout"></i> Keluar</button>
      </form>
    </nav>
  </aside>
  <main class="admin-main">
    <div class="admin-topbar">
      <div><h2 style="font-size:0.95rem;font-weight:500;">@yield('page-title','Dashboard')</h2></div>
      <div style="display:flex;align-items:center;gap:10px;">
        @yield('topbar-actions')
        <div style="width:36px;height:36px;border-radius:50%;background:var(--rose-light);display:flex;align-items:center;justify-content:center;font-size:0.78rem;font-weight:600;color:var(--rose-dark);">
          {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
        </div>
      </div>
    </div>
    <div class="admin-content">
      @if(session('success'))
        <div class="alert alert-success"><i class="ti ti-check"></i> {{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="alert alert-error"><i class="ti ti-alert-circle"></i> {{ session('error') }}</div>
      @endif
      @yield('content')
    </div>
  </main>
</div>
@yield('scripts')
</body>
</html>