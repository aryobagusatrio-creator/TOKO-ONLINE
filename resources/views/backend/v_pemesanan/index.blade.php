@extends('backend.layout')
@section('title', 'Pemesanan Masuk')
@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Pemesanan</h1>
        <span class="muted">Perbarui status pesanan/pengiriman — notifikasi akan dikirim otomatis ke pelanggan saat status berubah.</span>
    </div>
    <div class="actions">
        <a class="btn btn-sm {{ $tahap === 'aktif' ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('backend.pemesanan.index', ['tahap' => 'aktif']) }}">Perlu Diproses ({{ $totalAktif }})</a>
        <a class="btn btn-sm {{ $tahap === 'selesai' ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('backend.pemesanan.index', ['tahap' => 'selesai']) }}">Selesai / Diterima ({{ $totalSelesai }})</a>
        <a class="btn btn-sm {{ $tahap === 'dibatalkan' ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('backend.pemesanan.index', ['tahap' => 'dibatalkan']) }}">Dibatalkan ({{ $totalBatal }})</a>
        <a class="btn btn-sm {{ $tahap === 'semua' ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('backend.pemesanan.index', ['tahap' => 'semua']) }}">Semua</a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="stat">
            <span class="muted">Pesanan Perlu Diproses</span>
            <strong>{{ number_format($totalAktif, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat">
            <span class="muted">Masih Dikemas</span>
            <strong>{{ number_format($totalDikemas, 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat">
            <span class="muted">Sudah Diterima Customer</span>
            <strong>{{ number_format($totalSelesai, 0, ',', '.') }}</strong>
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
                    <th>Produk &amp; Qty</th>
                    <th>Pelanggan / Penerima</th>
                    <th>Alamat</th>
                    <th>Status Pengiriman</th>
                    <th>Waktu Bayar</th>
                    <th class="no-sort">Update Status (Auto-Notif)</th>
                    <th class="no-sort">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $row->kode_pesanan }}</strong><br>
                            <small class="muted">Rp {{ number_format($row->total, 0, ',', '.') }}</small>
                        </td>
                        <td>
                            <strong>{{ $row->produk?->nama_produk ?? '-' }}</strong><br>
                            <small class="muted">{{ $row->qty }} unit</small>
                        </td>
                        <td>
                            {{ $row->nama_penerima }}<br>
                            <small class="muted">{{ $row->no_telp }}</small>
                        </td>
                        <td><small>{{ $row->alamat }}</small></td>
                        <td>
                            @if($row->status === 'dibatalkan')
                                <span class="badge badge-danger">Pesanan Dibatalkan</span>
                            @else
                                <span class="badge {{ $row->sudah_diterima ? 'badge-success' : 'badge-info' }}">Tahap {{ $row->tahap_aktif }}/10 · {{ $row->tahap_aktif_nama }}</span>
                            @endif
                            <br>
                            <small class="muted">{{ $row->ekspedisi_label }} · Resi: {{ $row->nomor_resi_display }}</small>
                        </td>
                        <td>{{ $row->paid_at ? $row->paid_at->format('d/m/Y H:i') : '-' }}</td>
                        <td>
                            <form method="POST" action="{{ route('backend.pemesanan.pengiriman', $row) }}" class="d-flex align-items-center mb-0" style="gap:6px">
                                @csrf
                                @method('PATCH')
                                <select name="tahap_pengiriman" class="form-control form-control-sm" style="min-width:215px;min-height:34px;padding:2px 8px" aria-label="Status pesanan dan pengiriman">
                                    @foreach($tahapPengirimanList as $stepNum => $meta)
                                        <option value="{{ $stepNum }}" @selected($row->status !== 'dibatalkan' && $row->tahap_aktif === $stepNum)>{{ $stepNum }}. {{ $meta['nama'] }}</option>
                                    @endforeach
                                    <option value="dibatalkan" @selected($row->status === 'dibatalkan')>✕ Batalkan Pesanan</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                            </form>
                        </td>
                        <td>
                            <a href="{{ route('pengiriman.show', $row->kode_pesanan) }}" class="btn btn-outline-info btn-sm">Lacak</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
