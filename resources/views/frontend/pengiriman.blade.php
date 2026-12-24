@extends('frontend.layout')
@section('title', 'Informasi Pengiriman ' . $pesanan->kode_pesanan . ' | TokoOnline')
@section('content')
<style>
    .ship-hero { background: #FDF6EC; color: #1C1917; border: 2px solid #D4A373; border-radius: 12px; padding: 24px; margin-bottom: 24px; }
    .ship-hero.done { background: #F2F7EB; border-color: #365314; }
    .ship-badge { display: inline-block; background: #FFFFFF; color: #C2410C; border: 1px solid #D4A373; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 700; margin-bottom: 10px; }
    .ship-hero.done .ship-badge { color: #365314; border-color: #365314; }
    .ship-meta-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin-top: 18px; padding-top: 16px; border-top: 1px solid #D6D3D1; }
    .ship-meta-item small { display: block; color: #57534E; font-size: 12px; }
    .ship-meta-item strong { font-size: 14px; color: #1C1917; }

    .courier-logo { width: 52px; height: 52px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-weight: 700; color: #FFFFFF; background: #365314; }
    .awb-box { background: #FFFBF5; border: 1.5px solid #D6D3D1; border-radius: 8px; padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; }

    .track-timeline { position: relative; padding-left: 30px; margin-top: 16px; }
    .track-timeline::before { content: ''; position: absolute; left: 10px; top: 8px; bottom: 8px; width: 2px; background: #D6D3D1; }
    .track-item { position: relative; padding: 0 0 18px 10px; }
    .track-item:last-child { padding-bottom: 0; }
    .track-dot { position: absolute; left: -27px; top: 4px; width: 16px; height: 16px; border-radius: 9999px; border: 3px solid #FFFFFF; background: #A8A29E; }
    .track-item.state-done .track-dot { background: #365314; }
    .track-item.state-active .track-dot { background: #C2410C; width: 18px; height: 18px; left: -28px; top: 3px; }
    .track-item.state-pending .track-dot { background: #D6D3D1; }

    .track-card { border-radius: 8px; padding: 12px 16px; border: 1px solid #E7E5E4; background: #FFFFFF; }
    .track-item.state-active .track-card { background: #FDF6EC; border-color: #C2410C; }
    .track-item.state-done .track-card { background: #F2F7EB; border-color: #D9E5C9; }
    .track-item.state-pending .track-card { background: #FFFBF5; border-color: #E7E5E4; opacity: 0.85; }

    .track-title { font-family: var(--font-display); font-weight: 600; font-size: 15px; }
    .track-item.state-active .track-title { color: #9A3412; font-size: 16px; }
    .track-item.state-done .track-title { color: #365314; }
    .track-item.state-pending .track-title { color: #57534E; }

    .track-pill { font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; }
    .track-item.state-active .track-pill { background: #C2410C; color: #FFFFFF; }
    .track-item.state-done .track-pill { background: #DCFCE7; color: #166534; }
    .track-item.state-pending .track-pill { background: #F5F5F4; color: #57534E; }

    .track-collapsed .track-extra { display: none; }
</style>

<div class="my-4 d-flex justify-content-between align-items-center flex-wrap" style="gap:10px">
    <a href="{{ $isPetugas ? route('backend.pemesanan.index') : route('customer.pesanan.index') }}">← Kembali ke {{ $isPetugas ? 'Daftar Pemesanan' : 'Pesanan Saya' }}</a>
    <span class="muted small">Kode Pesanan: <strong class="code-mono">{{ $pesanan->kode_pesanan }}</strong></span>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

{{-- 1. HEADER INFORMASI PENGIRIMAN --}}
<div class="ship-hero {{ $currentTahap === 10 ? 'done' : '' }}">
    <div class="d-flex justify-content-between align-items-start flex-wrap" style="gap:12px">
        <div>
            <span class="ship-badge">{{ $currentTahap === 10 ? '✓ Pengiriman Selesai' : '● Tahap ' . $currentTahap . ' dari 10 · Sedang Berlangsung' }}</span>
            <h1 class="mb-1" style="font-size:24px;font-weight:700">{{ $pesanan->tahap_aktif_nama }}</h1>
            <div style="opacity:0.92">
                Estimasi tanggal kedatangan: <strong>{{ $pesanan->estimasi_tiba_display }}</strong>
            </div>
        </div>
        <div class="text-md-right">
            <div class="small" style="opacity:0.85">Layanan Ekspedisi</div>
            <strong style="font-size:16px">{{ $pesanan->ekspedisi_label }} · {{ $pesanan->layanan_label }}</strong>
        </div>
    </div>

    <div class="ship-meta-grid">
        <div class="ship-meta-item">
            <small>Nomor Resi (AWB)</small>
            <strong>{{ $pesanan->nomor_resi_display }}</strong>
        </div>
        <div class="ship-meta-item">
            <small>Tanggal Pesanan Dibuat</small>
            <strong>{{ $pesanan->created_at->format('d M Y, H:i') }} WIB</strong>
        </div>
        <div class="ship-meta-item">
            <small>Tanggal Paket Dikirim</small>
            <strong>{{ $pesanan->tanggal_dikirim ? $pesanan->tanggal_dikirim->format('d M Y, H:i') . ' WIB' : 'Menunggu diserahkan ke kurir' }}</strong>
        </div>
        <div class="ship-meta-item">
            <small>Status Pembayaran</small>
            <strong>{{ $pesanan->status === 'sudah_dibayar' ? 'Sudah Dibayar' : 'Menunggu Pembayaran' }}</strong>
        </div>
    </div>
</div>

<div class="row">
    {{-- KOLOM KIRI: TIMELINE TRACKING + INFO KURIR --}}
    <div class="col-lg-8">
        {{-- 3. CARD INFORMASI KURIR --}}
        <div class="panel mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px">
                <h5 class="mb-0">Informasi Kurir &amp; Ekspedisi</h5>
                <span class="badge badge-info">{{ $pesanan->layanan_label }}</span>
            </div>
            <div class="d-flex align-items-center mb-3" style="gap:14px">
                <div class="courier-logo" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="1" y="3" width="15" height="13" rx="2"></rect>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                    </svg>
                </div>
                <div class="flex-grow-1">
                    <div style="font-size:17px;font-weight:700">{{ $pesanan->ekspedisi_label }}</div>
                    <div class="small muted">Layanan: <strong>{{ $pesanan->layanan_label }}</strong> · Estimasi pengiriman: <strong>{{ $pesanan->estimasi_waktu_label }}</strong></div>
                </div>
            </div>
            <div class="awb-box">
                <div>
                    <div class="small muted">Nomor Resi (AWB)</div>
                    <strong id="awb-text" class="code-mono" style="font-size:17px;letter-spacing:0.6px">{{ $pesanan->nomor_resi_display }}</strong>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm copy-resi-btn" data-resi="{{ $pesanan->nomor_resi_display }}">Salin Nomor Resi</button>
            </div>
        </div>

        {{-- 2. TRACKING PERJALANAN PAKET (TIMELINE VERTIKAL 10 TAHAPAN) --}}
        <div class="panel mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-2" style="gap:8px">
                <div>
                    <h5 class="mb-0">Tracking Perjalanan Paket</h5>
                    <small class="muted">
                        <span style="color:#16a34a">● Selesai</span> ·
                        <span style="color:#f97316">● Sedang Berlangsung</span> ·
                        <span style="color:#94a3b8">● Belum Dilakukan</span>
                    </small>
                </div>
                <button type="button" id="toggle-history-btn" class="btn btn-sm btn-outline-secondary" aria-expanded="true">Ringkas Riwayat</button>
            </div>
            <div class="small mb-3 px-3 py-2 rounded" style="background:#FFFBF5;border:1px solid #D4A373;color:#1C1917">
                <strong>Lokasi DC Tujuan:</strong> {{ $pesanan->lokasi_dc }}
            </div>

            <div id="track-timeline" class="track-timeline">
                @foreach($timeline as $item)
                    <div class="track-item state-{{ $item['state'] }} {{ $item['is_latest'] ? '' : 'track-extra' }}">
                        <span class="track-dot" aria-hidden="true"></span>
                        <div class="track-card">
                            <div class="d-flex justify-content-between align-items-start flex-wrap" style="gap:6px">
                                <div class="track-title">
                                    {{ $item['tahap'] }}. {{ $item['nama'] }}
                                </div>
                                <span class="track-pill">
                                    @if($item['state'] === 'done')
                                        Selesai
                                    @elseif($item['state'] === 'active')
                                        Status Terbaru
                                    @else
                                        Menunggu
                                    @endif
                                </span>
                            </div>
                            <div class="small mt-1" style="color:#334155">
                                <strong>Lokasi:</strong> {{ $item['lokasi'] }}
                                ·
                                <strong>Waktu:</strong> {{ $item['waktu'] ? $item['waktu']->format('d M Y, H:i') . ' WIB' : 'Belum tersedia' }}
                            </div>
                            <div class="small muted mt-1">{{ $item['keterangan'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- KOLOM KANAN: ALAMAT PENERIMA + RINGKASAN PRODUK + AKSI PENGGUNA --}}
    <div class="col-lg-4">
        {{-- 4. INFORMASI ALAMAT PENERIMA --}}
        <div class="panel mb-4">
            <h5 class="mb-3">Alamat Penerima</h5>
            <div class="mb-2">
                <strong style="font-size:15px">{{ $pesanan->nama_penerima }}</strong><br>
                <span class="muted small">{{ $pesanan->no_telp }}</span>
            </div>
            <div class="small mb-3" style="line-height:1.55">{{ $pesanan->alamat }}</div>
            <table class="table table-sm mb-0" style="font-size:13px">
                <tr><td class="muted pl-0">Kecamatan</td><td class="text-right pr-0"><strong>{{ $pesanan->kecamatan ?: '-' }}</strong></td></tr>
                <tr><td class="muted pl-0">Kota / Kabupaten</td><td class="text-right pr-0"><strong>{{ $pesanan->kota ?: '-' }}</strong></td></tr>
                <tr><td class="muted pl-0">Provinsi</td><td class="text-right pr-0"><strong>{{ $pesanan->provinsi ?: '-' }}</strong></td></tr>
                <tr><td class="muted pl-0">Kode Pos</td><td class="text-right pr-0"><strong>{{ $pesanan->kode_pos ?: '-' }}</strong></td></tr>
            </table>
        </div>

        {{-- RINGKASAN PRODUK --}}
        <div class="panel mb-4">
            <h5 class="mb-3">Produk Dipesan</h5>
            @if($pesanan->produk)
                <div class="d-flex align-items-center mb-3" style="gap:12px">
                    <img src="{{ asset($pesanan->produk->foto) }}" alt="{{ $pesanan->produk->nama_produk }}" style="width:62px;height:62px;object-fit:cover;border-radius:8px;border:1px solid #e1e6eb">
                    <div>
                        <strong>{{ $pesanan->produk->nama_produk }}</strong>
                        <div class="small muted">{{ $pesanan->qty }} × Rp {{ number_format($pesanan->harga_satuan, 0, ',', '.') }}</div>
                        <div class="small font-weight-bold text-dark">Total: Rp {{ number_format($pesanan->total, 0, ',', '.') }}</div>
                    </div>
                </div>
            @endif
            <a href="{{ route('checkout.show', $pesanan->kode_pesanan) }}" class="btn btn-sm btn-outline-secondary btn-block">Lihat Detail Pembayaran</a>
        </div>

        {{-- 5. FITUR AKSI PENGGUNA --}}
        <div class="panel">
            <h5 class="mb-3">Aksi Pesanan</h5>
            <div class="d-flex flex-column" style="gap:8px">
                <button type="button" class="btn btn-outline-primary btn-block copy-resi-btn" data-resi="{{ $pesanan->nomor_resi_display }}">Salin Nomor Resi</button>

                @if(!$isPetugas && $pesanan->user_id === auth()->id())
                    <a href="{{ route('customer.pesan.index', ['produk_id' => $pesanan->produk_id]) }}" class="btn btn-info btn-block">Hubungi Penjual</a>

                    @if($pesanan->status === 'sudah_dibayar' && $currentTahap < 10)
                        <form method="POST" action="{{ route('pengiriman.terima', $pesanan->kode_pesanan) }}" class="mb-0">
                            @csrf
                            <button type="submit" class="btn btn-success btn-block" onclick="return confirm('Konfirmasi bahwa paket sudah Anda terima dengan baik?')">Pesanan Diterima</button>
                        </form>
                    @elseif($currentTahap === 10 && $pesanan->produk)
                        @if($pesanan->review)
                            <span class="badge badge-success py-2">✓ Anda Sudah Memberikan Penilaian</span>
                        @else
                            <a href="{{ route('katalog.show', $pesanan->produk) }}#tulis-ulasan" class="btn btn-warning btn-block">Berikan Penilaian</a>
                        @endif
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    document.querySelectorAll('.copy-resi-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const resi = btn.dataset.resi;
            const original = btn.textContent;
            const done = function () {
                btn.textContent = 'Resi Tersalin ✓';
                setTimeout(function () { btn.textContent = original; }, 1800);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(resi).then(done).catch(done);
            } else {
                const el = document.createElement('textarea');
                el.value = resi;
                document.body.appendChild(el);
                el.select();
                document.execCommand('copy');
                document.body.removeChild(el);
                done();
            }
        });
    });

    const toggleBtn = document.getElementById('toggle-history-btn');
    const timeline = document.getElementById('track-timeline');
    if (toggleBtn && timeline) {
        toggleBtn.addEventListener('click', function () {
            const collapsed = timeline.classList.toggle('track-collapsed');
            toggleBtn.textContent = collapsed ? 'Lihat Semua 10 Tahapan' : 'Ringkas Riwayat';
            toggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        });
    }
})();
</script>
@endsection
