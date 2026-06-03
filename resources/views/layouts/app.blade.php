<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Novella') — Toko Buku Online</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --blush:#FDF0F5; --rose-light:#FADDE9; --rose:#F0A0BF; --rose-deep:#D4608A; --rose-dark:#A03060;
      --sky-light:#E5F2FA; --sky:#A8D4E8; --sky-deep:#6AAAD0; --sky-dark:#3D7A99;
      --ink:#2C2C3A; --ink-soft:#5A5A6E; --ink-muted:#9A8A9A; --linen:#F5EEF2; --white:#FFFFFF;
      --font-head:'Playfair Display',Georgia,serif; --font-body:'DM Sans',sans-serif;
      --radius-sm:8px; --radius-md:14px; --radius-lg:22px; --radius-xl:32px;
      --shadow:0 4px 24px rgba(212,96,138,0.08); --transition:all 0.25s ease;
    }
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
    html{scroll-behavior:smooth;}
    body{font-family:var(--font-body);background:var(--blush);color:var(--ink);line-height:1.7;-webkit-font-smoothing:antialiased;}
    img{max-width:100%;display:block;}
    a{text-decoration:none;color:inherit;transition:var(--transition);}
    ul{list-style:none;}
    button{cursor:pointer;font-family:var(--font-body);border:none;outline:none;}
    input,select,textarea{font-family:var(--font-body);outline:none;}
    h1,h2,h3,h4{font-family:var(--font-head);line-height:1.25;color:var(--ink);}
    h1{font-size:clamp(1.8rem,5vw,3rem);font-weight:600;}
    h2{font-size:clamp(1.4rem,3vw,2rem);font-weight:500;}
    h3{font-size:1.2rem;font-weight:500;}
    p{color:var(--ink-soft);}

    /* NAVBAR */
    .navbar{position:sticky;top:0;z-index:100;background:rgba(253,240,245,0.93);backdrop-filter:blur(12px);border-bottom:1px solid var(--rose-light);padding:0 5%;display:flex;align-items:center;justify-content:space-between;height:68px;}
    .navbar .logo{font-family:var(--font-head);font-size:1.6rem;font-weight:600;color:var(--ink);}
    .navbar .logo span{color:var(--rose-deep);}
    .nav-links{display:flex;align-items:center;gap:28px;}
    .nav-links a{font-size:0.875rem;font-weight:500;color:var(--ink-muted);position:relative;}
    .nav-links a::after{content:'';position:absolute;bottom:-4px;left:0;width:0;height:2px;background:var(--rose-deep);border-radius:2px;transition:var(--transition);}
    .nav-links a:hover,.nav-links a.active{color:var(--rose-deep);}
    .nav-links a:hover::after,.nav-links a.active::after{width:100%;}
    .nav-actions{display:flex;align-items:center;gap:10px;}
    .nav-icon{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--ink-soft);font-size:1.1rem;transition:var(--transition);position:relative;}
    .nav-icon:hover{background:var(--rose-light);color:var(--rose-deep);}
    .cart-badge{position:absolute;top:4px;right:4px;width:18px;height:18px;background:var(--rose-deep);color:white;font-size:0.62rem;font-weight:600;border-radius:50%;display:flex;align-items:center;justify-content:center;}
    .hamburger{display:none;flex-direction:column;gap:5px;background:none;padding:4px;}
    .hamburger span{width:22px;height:2px;background:var(--ink);border-radius:2px;transition:var(--transition);}

    /* BUTTONS */
    .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 24px;border-radius:var(--radius-xl);font-size:0.875rem;font-weight:500;transition:var(--transition);cursor:pointer;border:2px solid transparent;}
    .btn-primary{background:var(--ink);color:var(--blush);border-color:var(--ink);}
    .btn-primary:hover{background:var(--rose-dark);border-color:var(--rose-dark);transform:translateY(-1px);}
    .btn-rose{background:var(--rose-deep);color:white;border-color:var(--rose-deep);}
    .btn-rose:hover{background:var(--rose-dark);border-color:var(--rose-dark);transform:translateY(-1px);}
    .btn-outline{background:transparent;color:var(--rose-deep);border-color:var(--rose);}
    .btn-outline:hover{background:var(--rose-light);border-color:var(--rose-deep);transform:translateY(-1px);}
    .btn-sky{background:var(--sky-deep);color:white;border-color:var(--sky-deep);}
    .btn-sky:hover{background:var(--sky-dark);}
    .btn-sm{padding:6px 16px;font-size:0.8rem;}
    .btn-full{width:100%;justify-content:center;}

    /* CARDS */
    .card{background:var(--white);border-radius:var(--radius-md);border:1px solid var(--rose-light);box-shadow:var(--shadow);overflow:hidden;transition:var(--transition);}
    .card:hover{transform:translateY(-4px);box-shadow:0 8px 32px rgba(212,96,138,0.15);border-color:var(--rose);}

    /* BOOK CARD */
    .book-card{cursor:pointer;}
    .book-cover-placeholder{width:100%;aspect-ratio:3/4;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;font-family:var(--font-head);font-style:italic;font-size:0.8rem;color:rgba(255,255,255,0.85);text-align:center;padding:16px;}
    .book-info{padding:14px 16px;}
    .book-genre{font-size:0.68rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:var(--sky-deep);margin-bottom:4px;}
    .book-title{font-family:var(--font-head);font-size:0.95rem;color:var(--ink);margin-bottom:2px;line-height:1.3;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
    .book-author{font-size:0.78rem;color:var(--ink-muted);margin-bottom:10px;}
    .book-price{font-size:0.95rem;font-weight:500;color:var(--rose-deep);}
    .book-price-old{font-size:0.78rem;color:var(--ink-muted);text-decoration:line-through;margin-left:6px;}

    /* BADGES */
    .badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:0.68rem;font-weight:600;letter-spacing:0.03em;}
    .badge-rose{background:var(--rose-light);color:var(--rose-dark);}
    .badge-sky{background:var(--sky-light);color:var(--sky-deep);}
    .badge-ink{background:var(--ink);color:var(--blush);}
    .badge-green{background:#DFF0D8;color:#2D6A2D;}
    .badge-amber{background:#FEF3CD;color:#856404;}
    .badge-red{background:#F8D7DA;color:#842029;}

    /* SECTION */
    .section{padding:64px 5%;}
    .section-label{font-size:0.72rem;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:var(--rose-deep);margin-bottom:8px;}
    .section-title{margin-bottom:12px;}
    .section-subtitle{color:var(--ink-muted);max-width:520px;}

    /* GRIDS */
    .books-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(175px,1fr));gap:20px;}
    .articles-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:24px;}

    /* FORMS */
    .form-group{margin-bottom:18px;}
    .form-label{display:block;font-size:0.82rem;font-weight:500;color:var(--ink);margin-bottom:6px;}
    .form-control{width:100%;padding:11px 16px;border:1.5px solid var(--rose-light);border-radius:var(--radius-sm);background:var(--white);color:var(--ink);font-size:0.9rem;font-family:var(--font-body);transition:var(--transition);}
    .form-control:focus{border-color:var(--rose);box-shadow:0 0 0 3px rgba(240,160,191,0.2);outline:none;}
    .form-control::placeholder{color:var(--ink-muted);}

    /* TABLE */
    .table-wrap{overflow-x:auto;border-radius:var(--radius-md);border:1px solid var(--rose-light);}
    table.data-table{width:100%;border-collapse:collapse;font-size:0.875rem;}
    table.data-table thead th{background:var(--rose-light);padding:12px 16px;text-align:left;font-weight:600;color:var(--rose-dark);font-size:0.72rem;letter-spacing:0.06em;text-transform:uppercase;white-space:nowrap;}
    table.data-table tbody tr{border-bottom:1px solid var(--linen);transition:var(--transition);}
    table.data-table tbody tr:last-child{border-bottom:none;}
    table.data-table tbody tr:hover{background:var(--blush);}
    table.data-table td{padding:12px 16px;color:var(--ink-soft);vertical-align:middle;}

    /* ALERTS */
    .alert{padding:12px 16px;border-radius:var(--radius-sm);font-size:0.875rem;margin-bottom:16px;display:flex;align-items:center;gap:10px;}
    .alert-success{background:#DFF0D8;color:#155724;border:1px solid #C3E6CB;}
    .alert-error{background:#F8D7DA;color:#721C24;border:1px solid #F5C6CB;}
    .alert-info{background:var(--sky-light);color:var(--sky-deep);border:1px solid var(--sky);}

    /* PAGINATION */
    .pagination{display:flex;gap:6px;align-items:center;justify-content:center;margin-top:36px;flex-wrap:wrap;}

    /* FOOTER */
    footer{background:var(--ink);color:rgba(255,255,255,0.65);padding:48px 5% 24px;}
    footer .footer-logo{font-family:var(--font-head);font-size:1.5rem;color:white;margin-bottom:10px;}
    footer .footer-logo span{color:var(--rose);}
    footer h4{color:white;font-size:0.875rem;margin-bottom:14px;}
    footer a{color:rgba(255,255,255,0.55);font-size:0.83rem;display:block;margin-bottom:8px;}
    footer a:hover{color:var(--rose);}
    .footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;margin-bottom:36px;}
    .footer-bottom{border-top:1px solid rgba(255,255,255,0.1);padding-top:20px;display:flex;justify-content:space-between;align-items:center;font-size:0.78rem;flex-wrap:wrap;gap:8px;}

    /* MOBILE NAV */
    .mobile-nav{display:none;position:fixed;top:68px;left:0;right:0;background:white;border-bottom:1px solid var(--rose-light);padding:12px 5%;z-index:99;flex-direction:column;gap:4px;}
    .mobile-nav.open{display:flex;}
    .mobile-nav a{padding:10px 12px;border-radius:var(--radius-sm);font-size:0.9rem;color:var(--ink-soft);}
    .mobile-nav a:hover{background:var(--rose-light);color:var(--rose-deep);}

    @media(max-width:768px){
      .nav-links{display:none;} .hamburger{display:flex;}
      .footer-grid{grid-template-columns:1fr 1fr;gap:24px;}
      .books-grid{grid-template-columns:repeat(2,1fr);gap:14px;}
      .section{padding:48px 4%;}
    }
    @media(max-width:480px){.footer-grid{grid-template-columns:1fr;}}
  </style>
  @yield('styles')
</head>
<body>

<nav class="navbar">
  <a href="{{ route('home') }}" class="logo">No<span>vella</span></a>
  <ul class="nav-links">
    <li><a href="{{ route('home') }}"          class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
    <li><a href="{{ route('books.index') }}"    class="{{ request()->routeIs('books.*') ? 'active' : '' }}">Katalog</a></li>
    <li><a href="{{ route('articles.index') }}" class="{{ request()->routeIs('articles.*') ? 'active' : '' }}">Artikel</a></li>
    @auth
    <li><a href="{{ route('order.history') }}"  class="{{ request()->routeIs('order.history') ? 'active' : '' }}">Riwayat</a></li>
    @endauth
  </ul>
  <div class="nav-actions">
    <a href="{{ route('cart.index') }}" class="nav-icon" title="Keranjang">
      <i class="ti ti-shopping-cart"></i>
      @php $cartCount = collect(session('cart', []))->sum('qty'); @endphp
      @if($cartCount > 0)
        <span class="cart-badge">{{ $cartCount }}</span>
      @endif
    </a>
    @auth
      <span style="font-size:0.82rem;color:var(--ink-muted);">Halo, <strong style="color:var(--rose-deep);">{{ auth()->user()->name }}</strong></span>
      @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="btn btn-sky btn-sm"><i class="ti ti-shield"></i> Admin</a>
      @endif
      <form action="{{ route('logout') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
      </form>
    @else
      <a href="{{ route('login') }}" class="btn btn-rose btn-sm"><i class="ti ti-login"></i> Masuk</a>
    @endauth
    <button class="hamburger" id="hamburger"><span></span><span></span><span></span></button>
  </div>
</nav>

<nav class="mobile-nav" id="mobile-nav">
  <a href="{{ route('home') }}">Beranda</a>
  <a href="{{ route('books.index') }}">Katalog</a>
  <a href="{{ route('articles.index') }}">Artikel</a>
  @auth
    <a href="{{ route('cart.index') }}">Keranjang</a>
    <a href="{{ route('order.history') }}">Riwayat Pesanan</a>
  @else
    <a href="{{ route('login') }}">Masuk</a>
  @endauth
</nav>

@if(session('success') || session('error'))
<div style="padding:0 5%;">
  @if(session('success'))
    <div class="alert alert-success" style="margin-top:16px;"><i class="ti ti-check"></i> {{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-error" style="margin-top:16px;"><i class="ti ti-alert-circle"></i> {{ session('error') }}</div>
  @endif
</div>
@endif

@yield('content')

<footer>
  <div class="footer-grid">
    <div>
      <div class="footer-logo">No<span>vella</span></div>
      <p style="font-size:0.85rem;max-width:240px;line-height:1.7;">Toko buku online terpercaya. Tempat cerita menemukan pembacanya.</p>
    </div>
    <div>
      <h4>Navigasi</h4>
      <a href="{{ route('home') }}">Beranda</a>
      <a href="{{ route('books.index') }}">Katalog Buku</a>
      <a href="{{ route('articles.index') }}">Artikel</a>
    </div>
    <div>
      <h4>Akun</h4>
      @auth
        <a href="{{ route('cart.index') }}">Keranjang</a>
        <a href="{{ route('order.history') }}">Riwayat Pesanan</a>
      @else
        <a href="{{ route('login') }}">Masuk</a>
        <a href="{{ route('register') }}">Daftar</a>
      @endauth
    </div>
    <div>
      <h4>Kontak</h4>
      <a href="#">novella@buku.id</a>
      <a href="#">+62 812-3456-7890</a>
      <a href="#">Semarang, Jawa Tengah</a>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© {{ date('Y') }} Novella. All rights reserved.</span>
    <span>Dibuat dengan <span style="color:var(--rose);">♥</span></span>
  </div>
</footer>

<script>
  document.getElementById('hamburger')?.addEventListener('click', () => {
    document.getElementById('mobile-nav').classList.toggle('open');
  });
  setTimeout(() => {
    document.querySelectorAll('.alert').forEach(a => a.style.display = 'none');
  }, 4000);
</script>
@yield('scripts')
</body>
</html>