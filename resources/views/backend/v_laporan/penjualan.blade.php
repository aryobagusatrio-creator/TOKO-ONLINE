@extends('backend.layout')
@section('title', 'Laporan Penjualan')
@section('content')
@php($cetakQuery = array_filter($data, fn($v) => $v !== null && $v !== ''))
<div class="page-head">
    <div>
        <h1 class="page-title">Laporan Penjualan</h1>
        <span class="muted">Rekap hasil penjualan berdasarkan tanggal, staff, kategori, produk, atau metode pembayaran.</span>
    </div>
    <a class="btn btn-primary" href="{{ route('backend.laporan.cetakpenjualan', $cetakQuery) }}" target="_blank" rel="noopener">Cetak Laporan PDF</a>
</div>

<form class="panel mb-4" method="GET" action="{{ route('backend.laporan.formpenjualan') }}">
    <div class="form-row">
        <div class="form-group col-md-3">
            <label for="tanggal_awal">Tanggal awal</label>
            <input class="form-control" id="tanggal_awal" type="date" name="tanggal_awal" value="{{ old('tanggal_awal', $data['tanggal_awal']) }}" required>
        </div>
        <div class="form-group col-md-3">
            <label for="tanggal_akhir">Tanggal akhir</label>
            <input class="form-control" id="tanggal_akhir" type="date" name="tanggal_akhir" value="{{ old('tanggal_akhir', $data['tanggal_akhir']) }}" required>
        </div>
        <div class="form-group col-md-3">
            <label for="staff_id">Staff yang Melayani</label>
            <select class="form-control" id="staff_id" name="staff_id">
                <option value="">Semua Staff</option>
                @foreach($staffList as $st)
                    <option value="{{ $st->id }}" @selected((string)$data['staff_id'] === (string)$st->id)>{{ $st->nama }}</option>
                @endforeach
                <option value="belum" @selected($data['staff_id'] === 'belum')>Belum dilayani</option>
            </select>
        </div>
        <div class="form-group col-md-3">
            <label for="kategori_id">Kategori</label>
            <select class="form-control" id="kategori_id" name="kategori_id">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $kat)
                    <option value="{{ $kat->id }}" @selected((string)$data['kategori_id'] === (string)$kat->id)>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="form-row align-items-end">
        <div class="form-group col-md-4 mb-md-0">
            <label for="produk_id">Produk</label>
            <select class="form-control" id="produk_id" name="produk_id">
                <option value="">Semua Produk</option>
                @foreach($produkList as $prd)
                    <option value="{{ $prd->id }}" @selected((string)$data['produk_id'] === (string)$prd->id)>{{ $prd->nama_produk }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-4 mb-md-0">
            <label for="metode_pembayaran">Metode Pembayaran</label>
            <select class="form-control" id="metode_pembayaran" name="metode_pembayaran">
                <option value="">Semua Metode</option>
                <option value="qris" @selected($data['metode_pembayaran'] === 'qris')>QRIS</option>
                <option value="atm" @selected($data['metode_pembayaran'] === 'atm')>Transfer ATM</option>
            </select>
        </div>
        <div class="form-group col-md-4 mb-0 d-flex" style="gap:8px">
            <button class="btn btn-info" type="submit">Filter</button>
            <a class="btn btn-secondary" href="{{ route('backend.laporan.formpenjualan') }}">Reset</a>
            <a class="btn btn-primary" href="{{ route('backend.laporan.cetakpenjualan', $cetakQuery) }}" target="_blank" rel="noopener">Cetak PDF</a>
        </div>
    </div>
</form>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat">
            <span class="muted">Total Hasil Penjualan</span>
            <strong>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat">
            <span class="muted">Total Harga Produk</span>
            <strong>Rp {{ number_format($totalHargaProduk, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat">
            <span class="muted">Total Quantity</span>
            <strong>{{ number_format($totalQuantity, 0, ',', '.') }} unit</strong>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat">
            <span class="muted">Jumlah Transaksi</span>
            <strong>{{ number_format($jumlahTransaksi, 0, ',', '.') }}</strong>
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
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Staff yang Melayani</th>
                    <th>Metode</th>
                    <th>Quantity</th>
                    <th>Harga Satuan</th>
                    <th>Total Harga Produk</th>
                    <th>Total Penjualan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $row->kode_pesanan }}</strong></td>
                        <td>{{ ($row->paid_at ?? $row->created_at)->format('d/m/Y H:i') }}</td>
                        <td>{{ $row->produk?->nama_produk ?? '-' }}</td>
                        <td>
                            @if($row->staff)
                                <span class="badge badge-info">{{ $row->staff->nama }}</span>
                            @else
                                <span class="muted">Belum dilayani</span>
                            @endif
                        </td>
                        <td>{{ $row->metode_label }}</td>
                        <td data-order="{{ $row->qty }}">{{ $row->qty }}</td>
                        <td data-order="{{ $row->harga_satuan }}">Rp {{ number_format($row->harga_satuan, 0, ',', '.') }}</td>
                        <td data-order="{{ $row->subtotal }}">Rp {{ number_format($row->subtotal, 0, ',', '.') }}</td>
                        <td data-order="{{ $row->total }}"><strong>Rp {{ number_format($row->total, 0, ',', '.') }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
