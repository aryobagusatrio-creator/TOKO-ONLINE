<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Laporan Penjualan ({{ $data['tanggal_awal'] }} s/d {{ $data['tanggal_akhir'] }})</title>
    <style>
        body { font: 13px Arial, sans-serif; color: #222; margin: 28px; }
        h1 { font-size: 20px; margin: 0 0 6px; }
        .meta { margin: 0 0 10px; color: #555; }
        .summary { display: flex; flex-wrap: wrap; gap: 12px; margin: 16px 0; }
        .summary-box { border: 1px solid #bbb; border-radius: 4px; padding: 10px 14px; min-width: 170px; background: #fafafa; }
        .summary-box span { display: block; font-size: 11px; color: #555; margin-bottom: 4px; }
        .summary-box strong { font-size: 15px; }
        table { border-collapse: collapse; width: 100%; margin: 16px 0; }
        th, td { border: 1px solid #999; padding: 7px 8px; text-align: left; }
        th { background: #eee; }
        tfoot td { background: #f5f5f5; font-weight: bold; }
        .num { text-align: right; white-space: nowrap; }
        .center { text-align: center; }
        .no-print { margin-bottom: 16px; }
        .no-print button, .no-print a { display: inline-block; padding: 9px 14px; margin-right: 8px; cursor: pointer; text-decoration: none; border: 1px solid #666; border-radius: 4px; font-size: 13px; }
        .no-print button { background: #1e40af; color: #fff; border-color: #1e40af; }
        .no-print a { background: #f3f4f6; color: #222; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; font-size: 11px; }
            tr { break-inside: avoid; }
            @page { size: A4 landscape; margin: 12mm; }
        }
    </style>
</head>
<body>
    @php($backQuery = array_filter($data, fn($v) => $v !== null && $v !== ''))
    <div class="no-print">
        <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
        <a href="{{ route('backend.laporan.formpenjualan', $backQuery) }}">Kembali</a>
    </div>

    <h1>TokoOnline — Laporan Penjualan</h1>
    <p class="meta">Periode: <strong>{{ $data['tanggal_awal'] }}</strong> sampai <strong>{{ $data['tanggal_akhir'] }}</strong></p>
    @if(!empty($filterLabels))
        <p class="meta">Filter aktif: @foreach($filterLabels as $k => $v)<strong>{{ $k }}:</strong> {{ $v }}@if(!$loop->last) · @endif @endforeach</p>
    @endif

    <div class="summary">
        <div class="summary-box">
            <span>Total Hasil Penjualan</span>
            <strong>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</strong>
        </div>
        <div class="summary-box">
            <span>Total Harga Produk</span>
            <strong>Rp {{ number_format($totalHargaProduk, 0, ',', '.') }}</strong>
        </div>
        <div class="summary-box">
            <span>Total Quantity</span>
            <strong>{{ number_format($totalQuantity, 0, ',', '.') }} unit</strong>
        </div>
        <div class="summary-box">
            <span>Jumlah Transaksi</span>
            <strong>{{ number_format($jumlahTransaksi, 0, ',', '.') }}</strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Kode Pesanan</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Staff yang Melayani</th>
                <th>Metode</th>
                <th class="center">Quantity</th>
                <th class="num">Harga Satuan</th>
                <th class="num">Total Harga Produk</th>
                <th class="num">Total Penjualan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $row->kode_pesanan }}</td>
                    <td>{{ ($row->paid_at ?? $row->created_at)->format('d/m/Y H:i') }}</td>
                    <td>{{ $row->produk?->nama_produk ?? '-' }}</td>
                    <td>{{ $row->staff?->nama ?? 'Belum dilayani' }}</td>
                    <td>{{ $row->metode_label }}</td>
                    <td class="center">{{ $row->qty }}</td>
                    <td class="num">Rp {{ number_format($row->harga_satuan, 0, ',', '.') }}</td>
                    <td class="num">Rp {{ number_format($row->subtotal, 0, ',', '.') }}</td>
                    <td class="num">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="center">Tidak ada data penjualan pada periode/filter ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if($rows->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="6" class="num">TOTAL</td>
                    <td class="center">{{ number_format($totalQuantity, 0, ',', '.') }}</td>
                    <td></td>
                    <td class="num">Rp {{ number_format($totalHargaProduk, 0, ',', '.') }}</td>
                    <td class="num">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <p class="meta">Dicetak: {{ now()->format('d/m/Y H:i') }} WIB</p>
</body>
</html>
