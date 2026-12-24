@extends('frontend.layout')
@section('title', 'Notifikasi Pelanggan | TokoOnline')
@section('content')
<div class="my-4">
    <div class="section-head">
        <div>
            <h1 class="catalog-title" style="font-size:26px">Notifikasi</h1>
            <p class="section-sub">Pemberitahuan otomatis mengenai status pesanan dan perjalanan paket Anda.</p>
        </div>
        <div class="d-flex flex-wrap" style="gap:8px">
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('customer.notifikasi.readAll') }}" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-sm">Tandai Semua Dibaca ({{ $unreadCount }})</button>
                </form>
            @endif
            <a href="{{ route('customer.pesanan.index') }}" class="btn btn-outline-secondary btn-sm">Pesanan Saya</a>
        </div>
    </div>

    <div class="panel">
        @forelse($rows as $row)
            <div class="{{ !$loop->first ? 'border-top pt-3 mt-3' : '' }} p-3 rounded" style="{{ !$row->is_read ? 'background:#FDF6EC;border:1px solid #D4A373' : '' }}">
                <div class="d-flex justify-content-between align-items-start flex-wrap" style="gap:6px">
                    <div>
                        <strong style="font-size:15px">{{ $row->judul }}</strong>
                        @if(!$row->is_read)
                            <span class="badge badge-primary ml-1">Baru</span>
                        @endif
                    </div>
                    <small class="muted">{{ $row->created_at->format('d M Y, H:i') }} WIB</small>
                </div>
                <p class="mt-2 mb-3 small" style="white-space:pre-line;color:#334155">{{ $row->pesan }}</p>
                <div class="d-flex flex-wrap align-items-center" style="gap:8px">
                    @if($row->pesanan)
                        <a href="{{ route('pengiriman.show', $row->pesanan->kode_pesanan) }}" class="btn btn-sm btn-primary">Lacak Pengiriman</a>
                        <a href="{{ route('checkout.show', $row->pesanan->kode_pesanan) }}" class="btn btn-sm btn-outline-secondary">Detail Pesanan</a>
                    @endif
                    @if(!$row->is_read)
                        <form method="POST" action="{{ route('customer.notifikasi.read', $row) }}" class="mb-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-info">Tandai Dibaca</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p class="muted text-center my-4 mb-0">Belum ada notifikasi untuk Anda.</p>
        @endforelse
    </div>
</div>
@endsection
