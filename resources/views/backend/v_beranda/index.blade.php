@extends('backend.layout')
@section('title', (string) auth()->user()->role === '1' ? 'Dashboard Super Admin' : 'Dashboard Admin')
@section('content')
@php
    $isSuperAdmin = (string) auth()->user()->role === '1';
@endphp

{{-- BANNER RINGKASAN OPERASIONAL --}}
<section class="admin-hero {{ $isSuperAdmin ? 'is-super' : 'is-staff' }} mb-4">
    <div class="d-flex justify-content-between align-items-start flex-wrap" style="gap:16px">
        <div>
            <span class="overline-tag d-inline-block mb-2">{{ $isSuperAdmin ? 'Panel Super Admin · Kontrol Penuh' : 'Panel Admin · Operasional Toko' }}</span>
            <h1 class="page-title mb-1">Selamat datang, {{ auth()->user()->nama }}</h1>
            <p class="muted mb-0" style="max-width:640px">
                @if($pesananAktif > 0 || $pesanBaru > 0 || $stokMenipisCount > 0)
                    Hari ini ada <strong>{{ $pesananAktif }} pesanan aktif</strong>, <strong>{{ $pesanBaru }} pesan belum dibaca</strong>, dan <strong>{{ $stokMenipisCount }} produk stok menipis</strong> yang perlu dipantau.
                @else
                    Seluruh pesanan, pesan pelanggan, dan stok produk dalam kondisi terkendali hari ini.
                @endif
            </p>
        </div>
        <div class="actions">
            <a href="{{ route('backend.produk.create') }}" class="btn btn-primary btn-sm">+ Tambah Produk</a>
            <a href="{{ route('backend.pemesanan.index') }}" class="btn btn-info btn-sm">Kelola Pemesanan</a>
            @if($isSuperAdmin)
                <a href="{{ route('backend.user.index') }}" class="btn btn-outline-primary btn-sm">Kelola User</a>
            @endif
            <a href="{{ route('backend.laporan.formpenjualan') }}" class="btn btn-outline-secondary btn-sm">Laporan Penjualan</a>
        </div>
    </div>
</section>

{{-- METRIK UTAMA --}}
<div class="row mb-4">
    <div class="col-6 col-xl-3 mb-3">
        <a href="{{ route('backend.transaksi.index') }}" class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Total Pendapatan</span>
                <span class="kpi-icon kpi-primary" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </span>
            </div>
            <div class="kpi-value code-mono">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
            <div class="kpi-sub">{{ number_format($transaksiDibayar, 0, ',', '.') }} transaksi sudah dibayar</div>
        </a>
    </div>
    <div class="col-6 col-xl-3 mb-3">
        <a href="{{ route('backend.pemesanan.index') }}" class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Pesanan &amp; Transaksi</span>
                <span class="kpi-icon kpi-sand" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13" rx="2"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                </span>
            </div>
            <div class="kpi-value code-mono">{{ number_format($transaksiDibayar + $transaksiMenunggu, 0, ',', '.') }}</div>
            <div class="kpi-sub">{{ $pesananAktif }} perlu dikirim · {{ $transaksiMenunggu }} belum bayar</div>
        </a>
    </div>
    <div class="col-6 col-xl-3 mb-3">
        <a href="{{ route('backend.produk.index') }}" class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Produk &amp; Stok</span>
                <span class="kpi-icon kpi-forest" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/></svg>
                </span>
            </div>
            <div class="kpi-value code-mono">{{ number_format($produk, 0, ',', '.') }}</div>
            <div class="kpi-sub">{{ $produkAktif }} aktif · {{ number_format($stok, 0, ',', '.') }} unit stok</div>
        </a>
    </div>
    <div class="col-6 col-xl-3 mb-3">
        <a href="{{ route('backend.user.index') }}" class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Pengguna Terdaftar</span>
                <span class="kpi-icon kpi-neutral" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </span>
            </div>
            <div class="kpi-value code-mono">{{ number_format($users, 0, ',', '.') }}</div>
            <div class="kpi-sub">{{ $customers }} customer · {{ $petugas }} petugas</div>
        </a>
    </div>
</div>

{{-- GRAFIK PENJUALAN 7 HARI + PRIORITAS LAYANAN --}}
<div class="row mb-4">
    <div class="col-lg-8 mb-3 mb-lg-0">
        <div class="panel h-100 mb-0">
            <div class="d-flex justify-content-between align-items-start flex-wrap mb-3" style="gap:8px">
                <div>
                    <h5 class="mb-1">Pendapatan Harian (7 Hari Terakhir)</h5>
                    <small class="muted">Dihitung dari pesanan berstatus sudah dibayar per tanggal pembayaran.</small>
                </div>
                <a href="{{ route('backend.laporan.formpenjualan') }}" class="btn btn-outline-secondary btn-sm">Buka Laporan</a>
            </div>
            <div class="admin-chart-grid">
                @foreach($chartDays as $day)
                    @php($pct = $day['total'] > 0 ? max(10, (int) round(($day['total'] / $maxChart) * 100)) : 4)
                    <div class="admin-chart-col">
                        <span class="admin-chart-val code-mono">
                            {{ $day['total'] > 0 ? 'Rp ' . number_format($day['total'] / 1000, 0, ',', '.') . 'k' : '0' }}
                        </span>
                        <div class="admin-chart-bar {{ $day['total'] > 0 ? 'has-val' : '' }}" style="height:{{ $pct }}%" title="{{ $day['label'] }}: Rp {{ number_format($day['total'], 0, ',', '.') }}"></div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-between pt-2">
                @foreach($chartDays as $day)
                    <div class="flex-fill text-center small muted">{{ $day['label'] }}</div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel h-100 mb-0">
            <h5 class="mb-3">Antrean Layanan</h5>
            <div class="queue-list">
                <a href="{{ route('backend.pesan.index') }}" class="queue-row">
                    <span>Pesan Customer</span>
                    <span class="badge {{ $pesanBaru > 0 ? 'badge-primary' : 'badge-secondary' }}">{{ $pesanBaru }} belum dibaca</span>
                </a>
                <a href="{{ route('backend.produk.index', ['stok' => 'menipis']) }}" class="queue-row">
                    <span>Stok Menipis (≤ 5)</span>
                    <span class="badge {{ $stokMenipisCount > 0 ? 'badge-warning' : 'badge-success' }}">{{ $stokMenipisCount }} produk</span>
                </a>
                <a href="{{ route('backend.review.index') }}" class="queue-row">
                    <span>Ulasan Produk</span>
                    <span class="badge badge-info">{{ $totalUlasan }} ulasan</span>
                </a>
                <a href="{{ route('backend.kategori.index') }}" class="queue-row">
                    <span>Kategori Aktif</span>
                    <span class="badge badge-secondary">{{ $kategori }} kategori</span>
                </a>
            </div>
            <div class="d-flex flex-column mt-3" style="gap:8px">
                <a href="{{ route('backend.pesan.index') }}" class="btn btn-primary btn-sm btn-block">Buka Kotak Masuk Customer</a>
                <a href="{{ route('backend.pemesanan.index') }}" class="btn btn-outline-info btn-sm btn-block">Proses Pengiriman Paket</a>
            </div>
        </div>
    </div>
</div>

{{-- PERINGATAN STOK + STOK PER KATEGORI --}}
<div class="row mb-4">
    <div class="col-lg-7 mb-3 mb-lg-0">
        <div class="panel h-100 mb-0">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px">
                <h5 class="mb-0">Peringatan Stok Menipis / Habis</h5>
                <a href="{{ route('backend.produk.index') }}" class="small font-weight-bold">Kelola produk</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr><th>Produk</th><th>Stok</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse($stokMenipis as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center" style="gap:10px">
                                        <img class="thumb" src="{{ asset($item->foto) }}" alt="{{ $item->nama_produk }}" width="44" height="44">
                                        <div>
                                            <strong>{{ $item->nama_produk }}</strong><br>
                                            <small class="muted">{{ $item->kategori->nama_kategori }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($item->stok === 0)
                                        <span class="badge badge-danger">Habis</span>
                                    @else
                                        <span class="badge badge-warning">{{ $item->stok }} unit</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('backend.produk.edit', $item) }}" class="btn btn-outline-primary btn-sm">Ubah Stok</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="muted text-center py-4">Semua produk memiliki stok aman (lebih dari 5 unit).</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel h-100 mb-0">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px">
                <h5 class="mb-0">Distribusi Stok per Kategori</h5>
                <a href="{{ route('backend.kategori.index') }}" class="small font-weight-bold">Kelola kategori</a>
            </div>
            @php($maxStok = max(1, (int) $stokPerKategori->max('total_stok')))
            @forelse($stokPerKategori as $kat)
                @php($sum = (int) ($kat->total_stok ?? 0))
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <strong>{{ $kat->nama_kategori }}</strong>
                        <span class="muted code-mono">{{ $kat->produk_count }} produk · {{ number_format($sum, 0, ',', '.') }} unit</span>
                    </div>
                    <div class="progress-label">
                        <span style="width:{{ min(100, round(($sum / $maxStok) * 100)) }}%"></span>
                    </div>
                </div>
            @empty
                <p class="muted mb-0">Belum ada kategori produk. Tambahkan kategori terlebih dahulu.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- TRANSAKSI TERBARU + LOG AKTIVITAS --}}
<div class="row">
    <div class="col-lg-8 mb-3 mb-lg-0">
        <div class="panel h-100 mb-0">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px">
                <div>
                    <h5 class="mb-0">Transaksi Terbaru</h5>
                    <small class="muted">Menampilkan 5 pesanan terbaru yang sudah dibayar.</small>
                </div>
                <a href="{{ route('backend.transaksi.index') }}" class="small font-weight-bold">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr><th>Kode</th><th>Produk</th><th>Penerima</th><th>Total</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($latestTransaksi as $t)
                            <tr>
                                <td><strong class="code-mono">{{ $t->kode_pesanan }}</strong></td>
                                <td>{{ $t->produk?->nama_produk ?? '-' }} <span class="muted">({{ $t->qty }}×)</span></td>
                                <td>
                                    {{ $t->nama_penerima }}<br>
                                    <small class="muted">{{ $t->paid_at ? $t->paid_at->format('d/m/Y H:i') : '-' }}</small>
                                </td>
                                <td class="code-mono font-weight-bold">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                                <td><span class="badge {{ $t->sudah_diterima ? 'badge-success' : 'badge-info' }}">{{ $t->status_pengiriman_label }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="muted text-center py-4">Belum ada transaksi yang dibayar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel h-100 mb-0">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px">
                <h5 class="mb-0">Log Aktivitas Terbaru</h5>
                <a href="{{ route('backend.log.index') }}" class="small font-weight-bold">Semua log</a>
            </div>
            <div class="activity-feed">
                @forelse($latestLogs->take(6) as $log)
                    <div class="activity-item">
                        <div class="d-flex justify-content-between align-items-center" style="gap:6px">
                            <span class="badge badge-secondary">{{ $log->modul }}</span>
                            <small class="muted">{{ $log->created_at->format('d/m H:i') }}</small>
                        </div>
                        <div class="small font-weight-bold mt-1">{{ $log->aksi }}</div>
                        <div class="small muted">{{ \Illuminate\Support\Str::limit($log->deskripsi, 76) }}</div>
                    </div>
                @empty
                    <p class="muted text-center py-4 mb-0">Belum ada aktivitas tercatat.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
