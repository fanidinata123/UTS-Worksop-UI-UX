<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk — Novella</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --blush:#FDF0F5; --rose-light:#FADDE9; --rose:#F0A0BF;
      --rose-deep:#D4608A; --rose-dark:#A03060;
      --sky-light:#E5F2FA; --sky:#A8D4E8; --sky-deep:#6AAAD0;
      --ink:#2C2C3A; --ink-muted:#9A8A9A;
      --font-head:'Playfair Display',Georgia,serif;
      --font-body:'DM Sans',sans-serif;
    }
    *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
    body { min-height:100vh; display:flex; font-family:var(--font-body); background:var(--blush); -webkit-font-smoothing:antialiased; }
    .login-left { flex:1; background:var(--ink); display:flex; flex-direction:column; align-items:center; justify-content:center; padding:48px; position:relative; overflow:hidden; }
    .circle1 { position:absolute; width:400px; height:400px; border-radius:50%; background:rgba(240,160,191,0.08); top:-100px; right:-100px; }
    .circle2 { position:absolute; width:280px; height:280px; border-radius:50%; background:rgba(168,212,232,0.06); bottom:-60px; left:-60px; }
    .login-brand { font-family:var(--font-head); font-size:2.8rem; color:white; margin-bottom:12px; position:relative; z-index:1; }
    .login-brand span { color:var(--rose); }
    .login-tag { font-size:1rem; color:rgba(255,255,255,0.5); font-style:italic; font-family:var(--font-head); text-align:center; max-width:260px; position:relative; z-index:1; }
    .deco-books { display:flex; gap:10px; margin-top:44px; align-items:flex-end; position:relative; z-index:1; }
    .deco-book { border-radius:4px 10px 10px 4px; border-left:4px solid rgba(255,255,255,0.15); }
    .login-right { width:480px; display:flex; align-items:center; justify-content:center; padding:48px 40px; }
    .login-box { width:100%; max-width:380px; }
    .form-group { margin-bottom:18px; }
    .form-label { display:block; font-size:0.82rem; font-weight:500; color:var(--ink); margin-bottom:6px; }
    .form-control { width:100%; padding:11px 16px; border:1.5px solid var(--rose-light); border-radius:8px; font-family:var(--font-body); font-size:0.9rem; color:var(--ink); background:white; outline:none; transition:all 0.25s; }
    .form-control:focus { border-color:var(--rose); box-shadow:0 0 0 3px rgba(240,160,191,0.2); }
    .btn-submit { display:flex; align-items:center; justify-content:center; gap:8px; width:100%; padding:11px 24px; border-radius:32px; font-size:0.875rem; font-weight:500; border:none; cursor:pointer; font-family:var(--font-body); background:var(--ink); color:white; margin-top:8px; transition:all 0.25s; }
    .btn-submit:hover { background:var(--rose-dark); }
    .hint { background:var(--sky-light); border:1px solid var(--sky); border-radius:8px; padding:10px 14px; font-size:0.8rem; color:var(--sky-deep); margin-bottom:20px; }
    .error-msg { background:#F8D7DA; border:1px solid #F5C6CB; color:#721C24; border-radius:8px; padding:10px 14px; font-size:0.82rem; margin-bottom:16px; }
    .pass-wrap { position:relative; }
    .pass-wrap .form-control { padding-right:44px; }
    .eye-btn { position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; color:var(--ink-muted); cursor:pointer; font-size:1rem; border:none; }
    @media (max-width:768px) { .login-left { display:none; } .login-right { width:100%; padding:32px 24px; } }
  </style>
</head>
<body>
<div class="login-left">
  <div class="circle1"></div>
  <div class="circle2"></div>
  <div class="login-brand">No<span>vella</span></div>
  <p class="login-tag">"Tempat cerita menemukan pembacanya"</p>
  <div class="deco-books">
    <div class="deco-book" style="width:44px;height:60px;background:#C06888;"></div>
    <div class="deco-book" style="width:44px;height:80px;background:#7AADCC;"></div>
    <div class="deco-book" style="width:44px;height:50px;background:#E8A0B8;"></div>
    <div class="deco-book" style="width:44px;height:70px;background:#9A8ABB;"></div>
    <div class="deco-book" style="width:44px;height:55px;background:#5DCAA5;"></div>
  </div>
</div>
<div class="login-right">
  <div class="login-box">
    <h2 style="font-family:'Playfair Display',serif;font-size:1.8rem;margin-bottom:6px;color:#2C2C3A;">Selamat datang</h2>
    <p style="color:#9A8A9A;font-size:0.9rem;margin-bottom:28px;">Masuk untuk melanjutkan ke Novella</p>

    @if ($errors->any())
      <div class="error-msg">
        <i class="ti ti-alert-circle"></i> {{ $errors->first() }}
      </div>
    @endif
    <form action="{{ route('login') }}" method="POST">
      @csrf
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@contoh.com" required>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <div class="pass-wrap">
          <input type="password" name="password" id="pwd" class="form-control" placeholder="Password" required>
          <button type="button" class="eye-btn" onclick="togglePwd()">
            <i class="ti ti-eye" id="eye-icon"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn-submit">
        <i class="ti ti-login"></i> Masuk
      </button>
    </form>
    <p style="text-align:center;font-size:0.85rem;color:#9A8A9A;margin-top:20px;">
      Belum punya akun? <a href="{{ route('register') }}" style="color:#D4608A;font-weight:500;">Daftar sekarang</a>
    </p>
  </div>
</div>
<script>
  function togglePwd() {
    var p = document.getElementById('pwd');
    var e = document.getElementById('eye-icon');
    if (p.type === 'password') { p.type = 'text'; e.className = 'ti ti-eye-off'; }
    else { p.type = 'password'; e.className = 'ti ti-eye'; }
  }
</script>
</body>
</html>