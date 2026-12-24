@extends('backend.layout')
@section('title', 'Riwayat Transaksi')
@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Riwayat Transaksi</h1>
        <span class="muted">Rekap riwayat seluruh pembayaran yang dilakukan oleh customer.</span>
    </div>
    <div class="actions">
        <a class="btn btn-sm {{ $status === 'sudah_dibayar' ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('backend.transaksi.index', ['status' => 'sudah_dibayar']) }}">Sudah Dibayar ({{ $totalDibayar }})</a>
        <a class="btn btn-sm {{ $status === 'menunggu_pembayaran' ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('backend.transaksi.index', ['status' => 'menunggu_pembayaran']) }}">Menunggu ({{ $totalMenunggu }})</a>
        <a class="btn btn-sm {{ $status === 'semua' ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('backend.transaksi.index', ['status' => 'semua']) }}">Semua</a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="stat">
            <span class="muted">Transaksi Sudah Dibayar</span>
            <strong>{{ number_format($totalDibayar, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat">
            <span class="muted">Total Pendapatan</span>
            <strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat">
            <span class="muted">Menunggu Pembayaran</span>
            <strong>{{ number_format($totalMenunggu, 0, ',', '.') }}</strong>
        </div>
    </div>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Pesanan</th>
                    <th>Produk</th>
                    <th>User / Penerima</th>
                    <th>Alamat</th>
                    <th>Qty</th>
                    <th>Proteksi</th>
                    <th>Pengiriman</th>
                    <th>Metode</th>
                    <th>Total</th>
                    <th>Waktu Bayar</th>
                    <th>Status Bayar</th>
                    <th>Status Pengiriman</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $row->kode_pesanan }}</strong></td>
                        <td>{{ $row->produk?->nama_produk ?? '-' }}</td>
                        <td>
                            {{ $row->nama_penerima }}<br>
                            <small class="muted">{{ $row->no_telp }}</small>
                        </td>
                        <td><small>{{ $row->alamat }}</small></td>
                        <td>{{ $row->qty }}</td>
                        <td>{{ $row->proteksi_kerusakan ? 'Ya' : 'Tidak' }}</td>
                        <td>{{ $row->pengiriman_label }}</td>
                        <td>{{ $row->metode_label }}</td>
                        <td><strong>Rp {{ number_format($row->total, 0, ',', '.') }}</strong></td>
                        <td>{{ $row->paid_at ? $row->paid_at->format('d/m/Y H:i') : '-' }}</td>
                        <td>
                            @if($row->status === 'sudah_dibayar')
                                <span class="badge badge-success">Sudah Dibayar</span>
                            @else
                                <span class="badge badge-warning">Menunggu</span>
                            @endif
                        </td>
                        <td>
                            @if($row->status === 'sudah_dibayar')
                                <span class="badge badge-info">{{ $row->status_pengiriman_label }}</span>
                            @else
                                <span class="muted small">Menunggu bayar</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
