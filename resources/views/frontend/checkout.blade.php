@extends('frontend.layout')
@section('title', 'Pembayaran - ' . $produk->nama_produk . ' | TokoOnline')
@section('content')
<div class="my-4">
    <a href="{{ route('katalog.show', $produk) }}">← Kembali ke detail produk</a>
</div>

<h1 class="catalog-title mb-3">Sistem Pembayaran</h1>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data pembayaran Anda.</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if($produk->stok < 1)
    <div class="panel text-center">
        <p class="mb-3">Maaf, stok produk ini sedang habis.</p>
        <a href="{{ route('katalog') }}" class="btn btn-info">Kembali ke katalog</a>
    </div>
@else
<form method="POST" action="{{ route('checkout.store', $produk) }}" id="checkout-form">
    @csrf
    <div class="row">
        <div class="col-lg-7">
            <div class="panel">
                <h5>1. Produk yang dibeli</h5>
                <div class="d-flex align-items-center flex-wrap" style="gap:16px">
                    <img src="{{ asset($produk->foto) }}" alt="{{ $produk->nama_produk }}" style="width:92px;height:92px;object-fit:cover;border-radius:8px;border:1px solid #e1e6eb">
                    <div class="flex-grow-1">
                        <span class="muted small">{{ $produk->kategori->nama_kategori }}</span>
                        <div style="font-size:18px;font-weight:700">{{ $produk->nama_produk }}</div>
                        <div class="price" style="font-size:17px">Rp {{ number_format($produk->harga, 0, ',', '.') }}</div>
                        <small class="muted">Stok tersedia: {{ $produk->stok }} unit · Berat: {{ $produk->berat }} kg</small>
                    </div>
                    <div style="width:110px">
                        <label for="qty" class="small mb-1">Jumlah</label>
                        <input type="number" id="qty" name="qty" class="form-control" min="1" max="{{ $produk->stok }}" value="{{ old('qty', $qty) }}" required>
                    </div>
                </div>
            </div>

            <div class="panel">
                <h5>2. Alamat pengiriman</h5>
                @guest
                    <p class="small muted mb-3">Sudah punya akun? <a href="{{ route('login') }}">Login</a> agar nama, nomor telepon, dan alamat terisi otomatis.</p>
                @endguest
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="nama_penerima">Nama penerima</label>
                        <input type="text" id="nama_penerima" name="nama_penerima" class="form-control" placeholder="Nama lengkap penerima" value="{{ old('nama_penerima', $user?->nama) }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="no_telp">No. Telp</label>
                        <input type="tel" id="no_telp" name="no_telp" class="form-control" placeholder="081234567890" pattern="[0-9]{10,13}" value="{{ old('no_telp', $user?->hp) }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat lengkap</label>
                    <textarea id="alamat" name="alamat" class="form-control" rows="2" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan" required>{{ old('alamat', $user?->alamat) }}</textarea>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="kecamatan">Kecamatan</label>
                        <input type="text" id="kecamatan" name="kecamatan" class="form-control" placeholder="Contoh: Kebayoran Baru" value="{{ old('kecamatan') }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="kota">Kota / Kabupaten</label>
                        <input type="text" id="kota" name="kota" class="form-control" placeholder="Contoh: Jakarta Selatan" value="{{ old('kota') }}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-8 mb-md-0">
                        <label for="provinsi">Provinsi</label>
                        <input type="text" id="provinsi" name="provinsi" class="form-control" placeholder="Contoh: DKI Jakarta" value="{{ old('provinsi') }}">
                    </div>
                    <div class="form-group col-md-4 mb-0">
                        <label for="kode_pos">Kode Pos</label>
                        <input type="text" id="kode_pos" name="kode_pos" class="form-control" placeholder="12190" maxlength="10" value="{{ old('kode_pos') }}">
                    </div>
                </div>
            </div>

            <div class="panel">
                <h5>3. Proteksi kerusakan</h5>
                <label class="d-flex align-items-start justify-content-between border rounded p-3 mb-0" style="cursor:pointer;gap:12px" for="proteksi_kerusakan">
                    <span class="d-flex align-items-start" style="gap:10px">
                        <input type="checkbox" id="proteksi_kerusakan" name="proteksi_kerusakan" value="1" class="mt-1" @checked(old('proteksi_kerusakan'))>
                        <span>
                            <strong>Tambah Proteksi Kerusakan</strong><br>
                            <small class="muted">Melindungi produk dari kerusakan fisik atau kecelakaan selama proses pengiriman.</small>
                        </span>
                    </span>
                    <strong style="white-space:nowrap;color:#C2410C">+ Rp {{ number_format($biayaProteksi, 0, ',', '.') }}</strong>
                </label>
            </div>

            <div class="panel">
                <h5>4. Opsi pengiriman</h5>
                @php($selectedShip = old('opsi_pengiriman', 'reguler'))
                @foreach($opsiPengiriman as $key => $info)
                    <label class="d-flex align-items-center justify-content-between border rounded p-3 mb-2" style="cursor:pointer;gap:12px" for="ship_{{ $key }}">
                        <span class="d-flex align-items-center" style="gap:10px">
                            <input type="radio" id="ship_{{ $key }}" name="opsi_pengiriman" value="{{ $key }}" data-cost="{{ $info['biaya'] }}" @checked($selectedShip === $key) required>
                            <span>
                                <strong>{{ $info['label'] }}</strong><br>
                                <small class="muted">Estimasi: {{ $info['estimasi'] }}</small>
                            </span>
                        </span>
                        <strong style="white-space:nowrap">Rp {{ number_format($info['biaya'], 0, ',', '.') }}</strong>
                    </label>
                @endforeach
            </div>

            <div class="panel">
                <h5>5. Metode pembayaran</h5>
                @php($selectedPay = old('metode_pembayaran', 'qris'))
                <label class="d-flex align-items-start border rounded p-3 mb-2" style="cursor:pointer;gap:10px" for="pay_atm">
                    <input type="radio" id="pay_atm" name="metode_pembayaran" value="atm" class="mt-1" @checked($selectedPay === 'atm') required>
                    <span class="flex-grow-1">
                        <strong>Transfer ATM / Virtual Account</strong><br>
                        <small class="muted">Bayar melalui ATM atau mobile banking ke nomor Virtual Account.</small>
                    </span>
                </label>
                <div id="bank-group" class="border rounded p-3 mb-2" style="background:#f8fafc;{{ $selectedPay === 'atm' ? '' : 'display:none' }}">
                    <label for="bank" class="small">Pilih Bank</label>
                    <select name="bank" id="bank" class="form-control">
                        <option value="">-- Pilih bank --</option>
                        @foreach($bankAtm as $bank)
                            <option value="{{ $bank }}" @selected(old('bank') === $bank)>{{ $bank }}</option>
                        @endforeach
                    </select>
                </div>
                <label class="d-flex align-items-start border rounded p-3 mb-0" style="cursor:pointer;gap:10px" for="pay_qris">
                    <input type="radio" id="pay_qris" name="metode_pembayaran" value="qris" class="mt-1" @checked($selectedPay === 'qris') required>
                    <span>
                        <strong>QRIS</strong><br>
                        <small class="muted">Scan kode QR dari semua aplikasi e-wallet atau mobile banking.</small>
                    </span>
                </label>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="panel" style="position:sticky;top:24px">
                <h5>Ringkasan pembayaran</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span class="muted">Harga produk (<span id="sum-qty">{{ old('qty', $qty) }}</span>×)</span>
                    <span id="sum-subtotal">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="muted">Proteksi kerusakan</span>
                    <span id="sum-proteksi">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="muted">Ongkos kirim (<span id="sum-ship-label">Reguler</span>)</span>
                    <span id="sum-ongkir">Rp 0</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <strong>Total bayar</strong>
                    <strong id="sum-total" class="price" style="font-size:24px">Rp 0</strong>
                </div>
                <button type="submit" class="btn btn-primary btn-block py-3">Bayar Sekarang</button>
                <p class="small muted text-center mt-3 mb-0">Transaksi ini bersifat simulasi untuk proyek Web Programming II.</p>
            </div>
        </div>
    </div>
</form>

<script>
(function () {
    const unitPrice = @json((float) $produk->harga);
    const protectionFee = @json((float) $biayaProteksi);
    const shipLabels = @json(collect($opsiPengiriman)->map(fn($v) => $v['label']));
    const qtyEl = document.getElementById('qty');
    const protEl = document.getElementById('proteksi_kerusakan');
    const shipEls = document.querySelectorAll('input[name="opsi_pengiriman"]');
    const payEls = document.querySelectorAll('input[name="metode_pembayaran"]');
    const bankGroup = document.getElementById('bank-group');
    const bankSelect = document.getElementById('bank');

    function rupiah(n) {
        return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    function updateSummary() {
        const qty = Math.max(1, parseInt(qtyEl.value, 10) || 1);
        const subtotal = unitPrice * qty;
        const proteksi = protEl.checked ? protectionFee : 0;
        const selectedShip = document.querySelector('input[name="opsi_pengiriman"]:checked');
        const ongkir = selectedShip ? parseFloat(selectedShip.dataset.cost) : 0;
        const shipKey = selectedShip ? selectedShip.value : 'reguler';

        document.getElementById('sum-qty').textContent = qty;
        document.getElementById('sum-subtotal').textContent = rupiah(subtotal);
        document.getElementById('sum-proteksi').textContent = rupiah(proteksi);
        document.getElementById('sum-ship-label').textContent = shipLabels[shipKey] || shipKey;
        document.getElementById('sum-ongkir').textContent = rupiah(ongkir);
        document.getElementById('sum-total').textContent = rupiah(subtotal + proteksi + ongkir);
    }

    function updatePaymentUI() {
        const isAtm = document.getElementById('pay_atm').checked;
        bankGroup.style.display = isAtm ? 'block' : 'none';
        bankSelect.required = isAtm;
    }

    qtyEl.addEventListener('input', updateSummary);
    protEl.addEventListener('change', updateSummary);
    shipEls.forEach(el => el.addEventListener('change', updateSummary));
    payEls.forEach(el => el.addEventListener('change', updatePaymentUI));

    updateSummary();
    updatePaymentUI();
})();
</script>
@endif
@endsection
