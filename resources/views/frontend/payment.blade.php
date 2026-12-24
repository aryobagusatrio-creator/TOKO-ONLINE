@extends('frontend.layout')
@section('title', 'Instruksi Pembayaran ' . $pesanan->kode_pesanan . ' | TokoOnline')
@section('content')
<div class="my-4">
    <a href="{{ route('katalog') }}">← Kembali ke katalog</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-lg-7">
        <div class="panel">
            <div class="d-flex justify-content-between align-items-start flex-wrap" style="gap:10px">
                <div>
                    <span class="muted small">Kode Pesanan</span>
                    <h1 class="catalog-title code-mono mb-1">{{ $pesanan->kode_pesanan }}</h1>
                    <small class="muted">{{ $pesanan->created_at->format('d/m/Y H:i') }}</small>
                </div>
                @if($pesanan->status === 'sudah_dibayar')
                    <span class="badge badge-success">Sudah Dibayar</span>
                @else
                    <span class="badge badge-warning">Menunggu Pembayaran (Simulasi)</span>
                @endif
            </div>
            <hr>
            @if($pesanan->status === 'sudah_dibayar')
                <div class="alert alert-success mb-3">
                    <strong>Pembayaran sudah diterima!</strong><br>
                    <small>Dikonfirmasi pada {{ $pesanan->paid_at ? $pesanan->paid_at->format('d/m/Y H:i') : '-' }} · Transaksi sudah tercatat di riwayat transaksi petugas.</small>
                </div>
            @endif
            <h5 class="mb-3">Instruksi pembayaran · {{ $pesanan->metode_label }}</h5>

            @if($pesanan->metode_pembayaran === 'atm')
                <div class="border rounded p-3 mb-3" style="background:#FFFBF5;border-color:#D6D3D1">
                    <div class="small muted">Bank tujuan</div>
                    <strong style="font-size:18px">{{ $pesanan->bank }}</strong>
                    <div class="small muted mt-3">Nomor Virtual Account (Simulasi)</div>
                    <div class="d-flex align-items-center flex-wrap" style="gap:10px">
                        <strong id="va-number" class="code-mono" style="font-size:22px;letter-spacing:1px">{{ $pesanan->nomor_va }}</strong>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="navigator.clipboard && navigator.clipboard.writeText(document.getElementById('va-number').textContent.replace(/\s+/g,''));this.textContent='Disalin'">Salin</button>
                    </div>
                    <div class="small muted mt-3">Total yang harus dibayar</div>
                    <div class="price" style="font-size:24px">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</div>
                </div>
                <ol class="small muted mb-0 pl-3">
                    <li>Masukkan kartu ATM / buka aplikasi mobile banking {{ $pesanan->bank }}.</li>
                    <li>Pilih menu Transfer ke Virtual Account.</li>
                    <li>Masukkan nomor VA di atas dan pastikan nominal sesuai.</li>
                    <li>Ini adalah tampilan simulasi pembayaran (tidak ada transaksi nyata).</li>
                </ol>
            @else
                <div class="text-center border rounded p-4 mb-3" style="background:#FFFBF5;border-color:#D6D3D1">
                    <div class="font-weight-bold mb-1">QRIS · TokoOnline (Simulasi)</div>
                    <div class="small muted mb-3">Scan kode QR di bawah menggunakan e-wallet atau mobile banking.</div>
                    <svg width="190" height="190" viewBox="0 0 21 21" role="img" aria-label="Kode QRIS Simulasi" style="background:#fff;padding:12px;border:1px solid #d5dde5;border-radius:8px">
                        <rect x="0" y="0" width="7" height="7" fill="#151b23"/><rect x="1" y="1" width="5" height="5" fill="#fff"/><rect x="2" y="2" width="3" height="3" fill="#151b23"/>
                        <rect x="14" y="0" width="7" height="7" fill="#151b23"/><rect x="15" y="1" width="5" height="5" fill="#fff"/><rect x="16" y="2" width="3" height="3" fill="#151b23"/>
                        <rect x="0" y="14" width="7" height="7" fill="#151b23"/><rect x="1" y="15" width="5" height="5" fill="#fff"/><rect x="2" y="16" width="3" height="3" fill="#151b23"/>
                        <rect x="9" y="1" width="1" height="1" fill="#151b23"/><rect x="11" y="1" width="2" height="1" fill="#151b23"/><rect x="8" y="3" width="2" height="2" fill="#151b23"/><rect x="11" y="4" width="1" height="2" fill="#151b23"/>
                        <rect x="9" y="7" width="3" height="2" fill="#151b23"/><rect x="2" y="9" width="2" height="2" fill="#151b23"/><rect x="5" y="9" width="3" height="1" fill="#151b23"/><rect x="13" y="9" width="2" height="2" fill="#151b23"/>
                        <rect x="17" y="9" width="3" height="1" fill="#151b23"/><rect x="10" y="11" width="2" height="2" fill="#151b23"/><rect x="15" y="12" width="2" height="2" fill="#151b23"/><rect x="9" y="15" width="2" height="2" fill="#151b23"/>
                        <rect x="13" y="15" width="2" height="1" fill="#151b23"/><rect x="18" y="15" width="2" height="2" fill="#151b23"/><rect x="12" y="18" width="3" height="2" fill="#151b23"/><rect x="17" y="19" width="3" height="1" fill="#151b23"/>
                        <rect x="8" y="12" width="1" height="3" fill="#151b23"/><rect x="14" y="17" width="2" height="2" fill="#151b23"/><rect x="6" y="11" width="1" height="2" fill="#151b23"/><rect x="19" y="11" width="1" height="3" fill="#151b23"/>
                    </svg>
                    <div class="price mt-3" style="font-size:24px">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</div>
                    <div class="small muted mt-2">Ini adalah kode QR simulasi untuk keperluan proyek, bukan QR pembayaran aktif.</div>
                </div>
            @endif
        </div>

        <div class="panel">
            <h5 class="mb-3">Alamat & Pengiriman</h5>
            <div class="mb-2"><strong>{{ $pesanan->nama_penerima }}</strong> · {{ $pesanan->no_telp }}</div>
            <div class="muted mb-3">{{ $pesanan->alamat }}</div>
            <div class="small"><strong>Opsi pengiriman:</strong> {{ $pesanan->pengiriman_label }}</div>
            <div class="small"><strong>Proteksi kerusakan:</strong> {{ $pesanan->proteksi_kerusakan ? 'Aktif (+ Rp ' . number_format($pesanan->biaya_proteksi, 0, ',', '.') . ')' : 'Tidak dipilih' }}</div>
            @if($pesanan->status === 'sudah_dibayar')
                <hr>
                <div class="small font-weight-bold mb-2">Status Pengiriman: <span class="badge badge-info">{{ $pesanan->status_pengiriman_label }}</span></div>
                <div class="row text-center">
                    @foreach(\App\Models\Pesanan::STATUS_PENGIRIMAN as $key => $label)
                        @php($done = $loop->iteration <= $pesanan->status_pengiriman_step)
                        <div class="col-6 col-sm-3 mb-2">
                            <div class="p-2 rounded border" style="{{ $done ? 'background:#FDF6EC;border-color:#C2410C;color:#9A3412;font-weight:600' : 'background:#FFFBF5;border-color:#E7E5E4;color:#78716C' }}">
                                <div>{{ $done ? '✓' : $loop->iteration }}</div>
                                <div style="font-size:11px">{{ $label }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-2">
                    <a href="{{ route('pengiriman.show', $pesanan->kode_pesanan) }}" class="btn btn-sm btn-info">Lihat Informasi &amp; Tracking Pengiriman (10 Tahap)</a>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel">
            <h5 class="mb-3">Detail pesanan</h5>
            <div class="d-flex align-items-center mb-3" style="gap:12px">
                <img src="{{ asset($pesanan->produk->foto) }}" alt="{{ $pesanan->produk->nama_produk }}" style="width:68px;height:68px;object-fit:cover;border-radius:8px;border:1px solid #e1e6eb">
                <div>
                    <div class="font-weight-bold">{{ $pesanan->produk->nama_produk }}</div>
                    <div class="small muted">{{ $pesanan->qty }} × Rp {{ number_format($pesanan->harga_satuan, 0, ',', '.') }}</div>
                </div>
            </div>
            <hr>
            <div class="d-flex justify-content-between mb-2">
                <span class="muted">Subtotal produk</span>
                <span>Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="muted">Proteksi kerusakan</span>
                <span>Rp {{ number_format($pesanan->biaya_proteksi, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <span class="muted">Ongkos kirim</span>
                <span>Rp {{ number_format($pesanan->biaya_pengiriman, 0, ',', '.') }}</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <strong>Total bayar</strong>
                <strong class="price" style="font-size:22px">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong>
            </div>
            @if($pesanan->status !== 'sudah_dibayar' && $pesanan->user_id === auth()->id())
                <form method="POST" action="{{ route('checkout.confirm', $pesanan->kode_pesanan) }}" class="mb-2">
                    @csrf
                    <button type="submit" class="btn btn-success btn-block py-2">Konfirmasi Sudah Bayar (Simulasi)</button>
                </form>
            @endif
            <a href="{{ route('katalog') }}" class="btn btn-info btn-block">Lanjut belanja</a>
        </div>
    </div>
</div>
@endsection
