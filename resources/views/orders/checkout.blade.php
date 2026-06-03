@extends('layouts.app')
@section('title','Pembayaran')
@section('styles')
<style>
.pay-layout { display:grid; grid-template-columns:1fr 340px; gap:24px; padding:32px 5%; }
.pay-section { background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:22px; margin-bottom:16px; }
.step-num { width:26px; height:26px; border-radius:50%; background:var(--rose-deep); color:white; font-size:0.78rem; font-weight:600; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0; margin-right:10px; }
.pay-method { border:1.5px solid var(--rose-light); border-radius:var(--radius-md); padding:13px 16px; display:flex; align-items:center; gap:12px; cursor:pointer; margin-bottom:8px; transition:var(--transition); }
.pay-method:hover { border-color:var(--rose); }
.pay-method.selected { border-color:var(--rose-deep); background:var(--blush); }
@media (max-width:768px) { .pay-layout { grid-template-columns:1fr; } }
</style>
@endsection
@section('content')
<div style="background:white; border-bottom:1px solid var(--rose-light); padding:14px 5%;">
  <div style="display:flex; align-items:center; gap:8px; font-size:0.8rem; color:var(--ink-muted);">
    <a href="{{ route('cart.index') }}" style="color:var(--ink-muted);">Keranjang</a>
    <i class="ti ti-chevron-right" style="font-size:0.72rem;"></i>
    <span style="color:var(--rose-deep);">Pembayaran</span>
  </div>
</div>

<div class="pay-layout">
  <div>
    <!-- ALAMAT -->
    <div class="pay-section">
      <div style="display:flex; align-items:center; margin-bottom:18px;">
        <span class="step-num">1</span>
        <h3 style="font-size:1rem;">Data Pengiriman</h3>
      </div>
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
        <div class="form-group">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" id="shipping_name" class="form-control" value="{{ auth()->user()->name }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">No. Telepon</label>
          <input type="text" id="shipping_phone" class="form-control" placeholder="08xxx" required>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Alamat Lengkap</label>
        <input type="text" id="shipping_address" class="form-control" placeholder="Jl. Contoh No. 1, RT/RW, Kelurahan" required>
      </div>
      <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px;">
        <div class="form-group">
          <label class="form-label">Kota</label>
          <input type="text" id="shipping_city" class="form-control" placeholder="Kota" required>
        </div>
        <div class="form-group">
          <label class="form-label">Provinsi</label>
          <input type="text" id="shipping_province" class="form-control" placeholder="Provinsi" required>
        </div>
        <div class="form-group">
          <label class="form-label">Kode Pos</label>
          <input type="text" id="shipping_postal" class="form-control" placeholder="00000" required>
        </div>
      </div>
    </div>

    <!-- PENGIRIMAN -->
    <div class="pay-section">
      <div style="display:flex; align-items:center; margin-bottom:18px;">
        <span class="step-num">2</span>
        <h3 style="font-size:1rem;">Metode Pengiriman</h3>
      </div>
      <div class="pay-method selected" id="ship-jne-reg" onclick="selectShip('JNE Reguler', this)">
        <input type="radio" name="ship" checked>
        <div>
          <p style="font-size:0.875rem; font-weight:500;">JNE Reguler</p>
          <p style="font-size:0.78rem; color:var(--ink-muted);">2–3 hari kerja · <span style="color:#2D7A4F;">Gratis</span></p>
        </div>
      </div>
      <div class="pay-method" id="ship-jne-exp" onclick="selectShip('JNE Express', this)">
        <input type="radio" name="ship">
        <div>
          <p style="font-size:0.875rem; font-weight:500;">JNE Express</p>
          <p style="font-size:0.78rem; color:var(--ink-muted);">1 hari kerja · Rp 15.000</p>
        </div>
      </div>
      <div class="pay-method" id="ship-sicepat" onclick="selectShip('SiCepat', this)">
        <input type="radio" name="ship">
        <div>
          <p style="font-size:0.875rem; font-weight:500;">SiCepat</p>
          <p style="font-size:0.78rem; color:var(--ink-muted);">2–4 hari kerja · Rp 10.000</p>
        </div>
      </div>
    </div>

    <!-- PEMBAYARAN MIDTRANS -->
    <div class="pay-section">
      <div style="display:flex; align-items:center; margin-bottom:18px;">
        <span class="step-num">3</span>
        <h3 style="font-size:1rem;">Metode Pembayaran</h3>
      </div>
      <div style="background:var(--sky-light); border:1px solid var(--sky); border-radius:var(--radius-sm); padding:12px 16px; font-size:0.82rem; color:var(--sky-deep); margin-bottom:16px; display:flex; align-items:center; gap:8px;">
        <i class="ti ti-shield-check"></i>
        <span>Pembayaran diproses aman oleh <strong>Midtrans</strong> — mendukung Transfer Bank, GoPay, OVO, QRIS, Kartu Kredit, Alfamart, Indomaret.</span>
      </div>
      <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <span style="display:inline-flex; align-items:center; gap:6px; padding:6px 12px; border:1px solid var(--rose-light); border-radius:8px; font-size:0.78rem; color:var(--ink-soft); background:white;"><i class="ti ti-building-bank"></i> Bank Transfer</span>
        <span style="display:inline-flex; align-items:center; gap:6px; padding:6px 12px; border:1px solid var(--rose-light); border-radius:8px; font-size:0.78rem; color:var(--ink-soft); background:white;"><i class="ti ti-credit-card"></i> GoPay / OVO</span>
        <span style="display:inline-flex; align-items:center; gap:6px; padding:6px 12px; border:1px solid var(--rose-light); border-radius:8px; font-size:0.78rem; color:var(--ink-soft); background:white;"><i class="ti ti-qrcode"></i> QRIS</span>
        <span style="display:inline-flex; align-items:center; gap:6px; padding:6px 12px; border:1px solid var(--rose-light); border-radius:8px; font-size:0.78rem; color:var(--ink-soft); background:white;"><i class="ti ti-building-store"></i> Minimarket</span>
      </div>
    </div>
  </div>

  <!-- RINGKASAN -->
  <div>
    <div style="background:white; border:1px solid var(--rose-light); border-radius:var(--radius-md); padding:22px; position:sticky; top:88px;">
      <h4 style="margin-bottom:16px;">Ringkasan Pesanan</h4>
      @foreach($cart as $item)
      <div style="display:flex; gap:10px; padding:10px 0; border-bottom:1px solid var(--linen);">
        <div style="width:42px; height:56px; border-radius:4px; background:{{ $item['cover'] }}; display:flex; align-items:center; justify-content:center; color:rgba(255,255,255,0.8); font-size:0.9rem; flex-shrink:0;"><i class="ti ti-book"></i></div>
        <div style="flex:1;">
          <p style="font-size:0.8rem; font-weight:500; color:var(--ink); line-height:1.3;">{{ Str::limit($item['title'], 28) }}</p>
          <p style="font-size:0.72rem; color:var(--ink-muted);">x{{ $item['qty'] }}</p>
          <p style="font-size:0.82rem; color:var(--rose-deep); font-weight:500;">Rp {{ number_format($item['price']*$item['qty'],0,',','.') }}</p>
        </div>
      </div>
      @endforeach
      <div style="margin-top:14px;">
        <div style="display:flex; justify-content:space-between; font-size:0.875rem; padding:7px 0; color:var(--ink-muted);"><span>Subtotal</span><span>Rp {{ number_format($total,0,',','.') }}</span></div>
        <div style="display:flex; justify-content:space-between; font-size:0.875rem; padding:7px 0; color:var(--ink-muted);"><span>Ongkos Kirim</span><span id="ship-cost" style="color:#2D7A4F;">Gratis</span></div>
        <div style="display:flex; justify-content:space-between; font-size:1rem; font-weight:500; padding:12px 0; border-top:1px solid var(--rose-light); margin-top:6px;">
          <span>Total</span>
          <span id="grand-total" style="color:var(--rose-deep); font-family:var(--font-head);">Rp {{ number_format($total,0,',','.') }}</span>
        </div>
      </div>
      <button type="button" id="pay-btn" class="btn btn-primary btn-full" style="margin-top:4px;" onclick="doPay()">
        <i class="ti ti-credit-card"></i> Bayar via Midtrans
      </button>
      <p style="font-size:0.72rem; color:var(--ink-muted); text-align:center; margin-top:10px;"><i class="ti ti-lock"></i> Transaksi aman &amp; terenkripsi</p>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
  var selectedShip = 'JNE Reguler';
  var baseTotal = {{ $total }};

  function selectShip(method, el) {
    selectedShip = method;
    document.querySelectorAll('.pay-method').forEach(function(m){ m.classList.remove('selected'); });
    el.classList.add('selected');
    var cost = method === 'JNE Express' ? 15000 : (method === 'SiCepat' ? 10000 : 0);
    document.getElementById('ship-cost').textContent = cost > 0 ? 'Rp ' + cost.toLocaleString('id-ID') : 'Gratis';
    document.getElementById('grand-total').textContent = 'Rp ' + (baseTotal + cost).toLocaleString('id-ID');
  }

  function doPay() {
    var btn = document.getElementById('pay-btn');
    var fields = ['shipping_name','shipping_phone','shipping_address','shipping_city','shipping_province','shipping_postal'];
    var valid = true;
    fields.forEach(function(f) {
      var el = document.getElementById(f);
      if (!el.value.trim()) { el.style.borderColor = '#D4608A'; valid = false; }
      else { el.style.borderColor = ''; }
    });
    if (!valid) { alert('Harap lengkapi semua data pengiriman.'); return; }

    btn.disabled = true;
    btn.innerHTML = '<i class="ti ti-loader"></i> Memproses...';

    fetch('{{ route("order.snap-token") }}', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
      body: JSON.stringify({
        shipping_name:     document.getElementById('shipping_name').value,
        shipping_phone:    document.getElementById('shipping_phone').value,
        shipping_address:  document.getElementById('shipping_address').value,
        shipping_city:     document.getElementById('shipping_city').value,
        shipping_province: document.getElementById('shipping_province').value,
        shipping_postal:   document.getElementById('shipping_postal').value,
        shipping_method:   selectedShip,
        payment_method:    'Midtrans',
      })
    })
    .then(function(res){ return res.json(); })
    .then(function(data) {
      if (data.snap_token) {
        var orderNumber = data.order_number;
        window.snap.pay(data.snap_token, {
          onSuccess: function(result) {
            // Update status ke 'proses' langsung dari frontend
            fetch('{{ route("order.update-status") }}', {
              method: 'POST',
              credentials: 'same-origin',
              headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
              body: JSON.stringify({ order_number: orderNumber })
            }).finally(function() {
              window.location.href = '{{ route("order.history") }}?success=1';
            });
          },
          onPending: function(result) { window.location.href = '{{ route("order.history") }}?pending=1'; },
          onError:   function(result) { btn.disabled=false; btn.innerHTML='<i class="ti ti-credit-card"></i> Bayar via Midtrans'; alert('Pembayaran gagal.'); },
          onClose:   function()       { btn.disabled=false; btn.innerHTML='<i class="ti ti-credit-card"></i> Bayar via Midtrans'; }
        });
      } else {
        throw new Error(data.message || 'Gagal mendapatkan token');
      }
    })
    .catch(function(err) {
      btn.disabled = false;
      btn.innerHTML = '<i class="ti ti-credit-card"></i> Bayar via Midtrans';
      alert('Error: ' + err.message);
    });
  }
</script>
@endsection