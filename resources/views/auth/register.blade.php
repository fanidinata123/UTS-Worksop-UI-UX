<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Daftar — Novella</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
  <style>
    :root{--rose-deep:#D4608A;--rose-light:#FADDE9;--rose:#F0A0BF;--ink:#2C2C3A;--ink-muted:#9A8A9A;--blush:#FDF0F5;--font-head:'Playfair Display',serif;--font-body:'DM Sans',sans-serif;}
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
    body{min-height:100vh;display:flex;align-items:center;justify-content:center;background:var(--blush);font-family:var(--font-body);padding:24px;}
    .box{width:100%;max-width:420px;background:white;border-radius:20px;padding:36px;border:1px solid var(--rose-light);box-shadow:0 4px 24px rgba(212,96,138,0.08);}
    .form-group{margin-bottom:16px;}
    .form-label{display:block;font-size:0.82rem;font-weight:500;margin-bottom:6px;color:var(--ink);}
    .form-control{width:100%;padding:11px 16px;border:1.5px solid var(--rose-light);border-radius:8px;font-family:var(--font-body);font-size:0.9rem;color:var(--ink);outline:none;transition:all 0.25s;}
    .form-control:focus{border-color:var(--rose);box-shadow:0 0 0 3px rgba(240,160,191,0.2);}
    .btn{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:11px;border-radius:32px;font-size:0.875rem;font-weight:500;border:none;cursor:pointer;font-family:var(--font-body);background:var(--rose-deep);color:white;margin-top:8px;transition:all 0.25s;}
    .btn:hover{background:#A03060;}
    .error{background:#F8D7DA;border:1px solid #F5C6CB;color:#721C24;border-radius:8px;padding:10px 14px;font-size:0.82rem;margin-bottom:12px;}
  </style>
</head>
<body>
<div class="box">
  <div style="text-align:center;margin-bottom:24px;">
    <a href="{{ route('home') }}" style="font-family:var(--font-head);font-size:1.8rem;color:var(--ink);text-decoration:none;">No<span style="color:var(--rose-deep);">vella</span></a>
  </div>
  <h2 style="font-family:var(--font-head);font-size:1.4rem;margin-bottom:4px;">Buat Akun Baru</h2>
  <p style="font-size:0.85rem;color:var(--ink-muted);margin-bottom:24px;">Bergabung dengan ribuan pembaca Novella</p>
  @if($errors->any())
    <div class="error">{{ $errors->first() }}</div>
  @endif
  <form action="{{ route('register') }}" method="POST">
    @csrf
    <div class="form-group">
      <label class="form-label">Nama Lengkap</label>
      <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Nama lengkap" required>
    </div>
    <div class="form-group">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@contoh.com" required>
    </div>
    <div class="form-group">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
    </div>
    <div class="form-group">
      <label class="form-label">Konfirmasi Password</label>
      <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
    </div>
    <button type="submit" class="btn"><i class="ti ti-user-plus"></i> Daftar Sekarang</button>
  </form>
  <p style="text-align:center;font-size:0.85rem;color:var(--ink-muted);margin-top:16px;">Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--rose-deep);font-weight:500;">Masuk</a></p>
</div>
</body>
</html>