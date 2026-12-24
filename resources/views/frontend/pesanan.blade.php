@extends('frontend.layout')
@section('title', 'Pesanan Saya & Info Pengiriman | TokoOnline')
@section('content')
<div class="my-4">
    <div class="section-head">
        <div>
            <h1 class="catalog-title" style="font-size:26px">Pesanan Saya</h1>
            <p class="section-sub">Pantau status pesanan, lacak perjalanan paket, dan berikan ulasan produk.</p>
        </div>
        <div class="d-flex flex-wrap" style="gap:8px">
            <a href="{{ route('customer.notifikasi.index') }}" class="btn btn-outline-primary btn-sm">Notifikasi</a>
            <a href="{{ route('customer.pesan.index') }}" class="btn btn-outline-info btn-sm">Tanya Admin</a>
        </div>
    </div>

    {{-- TAB DASHBOARD PESANAN --}}
    @php
        $tabLabels = [
            'semua' => 'Semua',
            'belum_dibayar' => 'Belum Dibayar',
            'dikemas' => 'Dikemas',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];
    @endphp
    <div class="mp-tabs">
        @foreach($tabLabels as $key => $label)
            <a href="{{ route('customer.pesanan.index', $key === 'semua' ? [] : ['tab' => $key]) }}" class="mp-tab {{ $tab === $key ? 'active' : '' }}">
                {{ $label }} ({{ $counts[$key] ?? 0 }})
            </a>
        @endforeach
    </div>

    @forelse($rows as $row)
        @php($currentStep = $row->status_pengiriman_step)
        <div class="panel mb-3">
            <div class="d-flex justify-content-between align-items-start flex-wrap" style="gap:12px">
                <div class="d-flex align-items-center" style="gap:14px">
                    @if($row->produk?->foto)
                        <img src="{{ asset($row->produk->foto) }}" alt="{{ $row->produk->nama_produk }}" style="width:72px;height:72px;object-fit:cover;border-radius:10px;border:1px solid #EEEEEE">
                    @endif
                    <div>
                        <div class="small muted"><span class="code-mono">{{ $row->kode_pesanan }}</span> · {{ $row->created_at->format('d M Y, H:i') }}</div>
                        <strong style="font-size:16px">{{ $row->produk?->nama_produk ?? '-' }}</strong>
                        <div class="small muted">{{ $row->qty }} unit · Total: <strong class="text-dark">Rp {{ number_format($row->total, 0, ',', '.') }}</strong></div>
                    </div>
                </div>
                <div class="text-md-right">
                    @if($row->status === 'sudah_dibayar')
                        <span class="badge {{ $row->sudah_diterima ? 'badge-success' : 'badge-info' }}">{{ $row->status_pengiriman_label }}</span>
                    @elseif($row->status === 'dibatalkan')
                        <span class="badge badge-danger">Dibatalkan</span>
                    @else
                        <span class="badge badge-warning">Belum Dibayar</span>
                    @endif
                </div>
            </div>

            <hr>

            @if($row->status === 'sudah_dibayar')
                <div class="row text-center mb-3">
                    @foreach($steps as $key => $label)
                        @php($done = $loop->iteration <= $currentStep)
                        <div class="col-6 col-md-3 mb-2">
                            <div class="p-2 rounded border" style="{{ $done ? 'background:#FDF6EC;border-color:#C2410C;color:#9A3412;font-weight:600' : 'background:#FFFBF5;border-color:#E7E5E4;color:#78716C' }}">
                                <div style="font-size:14px">{{ $done ? '✓' : $loop->iteration }}</div>
                                <div class="small">{{ $label }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap:10px">
                <div class="small muted">
                    Penerima: <strong>{{ $row->nama_penerima }}</strong> · {{ $row->ekspedisi_label }} ({{ $row->layanan_label }})
                </div>
                <div class="d-flex flex-wrap" style="gap:8px">
                    <a href="{{ route('pengiriman.show', $row->kode_pesanan) }}" class="btn btn-sm btn-info">Lacak Pengiriman</a>
                    <a href="{{ route('checkout.show', $row->kode_pesanan) }}" class="btn btn-sm btn-outline-secondary">Lihat Detail</a>
                    @if($row->produk)
                        <a href="{{ route('customer.pesan.index', ['produk_id' => $row->produk->id]) }}" class="btn btn-sm btn-outline-info">Tanya Admin</a>
                        @if($row->sudah_diterima)
                            @if($row->review)
                                <span class="badge badge-success align-self-center px-2 py-2">✓ Sudah Diulas</span>
                            @else
                                <a href="{{ route('katalog.show', $row->produk) }}#tulis-ulasan" class="btn btn-sm btn-primary">Berikan Penilaian</a>
                            @endif
                        @endif
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="panel text-center py-5">
            <p class="muted mb-3">Belum ada pesanan pada kategori ini.</p>
            <a href="{{ route('katalog.produk') }}" class="btn btn-primary">Belanja Sekarang</a>
        </div>
    @endforelse
</div>
@endsection
