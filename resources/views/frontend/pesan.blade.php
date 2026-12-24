@extends('frontend.layout')
@section('title', 'Pesan | TokoOnline')
@section('content')
<style>
    .chat-room-card { display: flex; align-items: center; gap: 14px; padding: 14px 16px; border: 1px solid #E7E5E4; border-radius: 8px; background: #FFFFFF; text-decoration: none; color: inherit; transition: border-color .15s, background .15s; }
    .chat-room-card:hover { text-decoration: none; color: inherit; border-color: #D6D3D1; background: #FFFBF5; }
    .chat-room-card.has-unread { border-color: #D4A373; background: #FDF6EC; }
    .chat-room-thumb { width: 64px; height: 64px; border-radius: 8px; object-fit: cover; border: 1px solid #E7E5E4; flex-shrink: 0; }
    .chat-unread-dot { display: inline-flex; align-items: center; justify-content: center; min-width: 22px; height: 22px; padding: 0 7px; border-radius: 4px; background: #C2410C; color: #FFFFFF; font-size: 11px; font-weight: 700; }
</style>

<div class="my-4 d-flex justify-content-between align-items-center flex-wrap" style="gap:10px">
    <div>
        <a href="{{ route('katalog') }}">← Kembali ke katalog</a>
        <h1 class="catalog-title mt-2 mb-0">Pesan</h1>
        <p class="muted mb-0">Kirim pertanyaan, pesan, atau lampiran foto dan video kepada Admin untuk setiap produk.</p>
    </div>
    <a href="{{ route('customer.pesanan.index') }}" class="btn btn-outline-secondary">Pesanan Saya</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="panel mb-4">
    <h6 class="mb-2">Mulai Tanya Produk Baru</h6>
    <form method="GET" action="{{ route('customer.pesan.index') }}" class="form-row align-items-end">
        <div class="form-group col-md-9 mb-md-0">
            <select name="produk_id" class="form-control" required aria-label="Pilih produk untuk ditanyakan">
                <option value="">-- Pilih produk yang ingin ditanyakan --</option>
                @foreach($produkList as $prd)
                    <option value="{{ $prd->id }}">{{ $prd->nama_produk }} (Rp {{ number_format($prd->harga, 0, ',', '.') }})</option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-3 mb-0">
            <button type="submit" class="btn btn-primary btn-block">Buka Ruang Chat</button>
        </div>
    </form>
</div>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Daftar Percakapan Produk</h5>
        <span class="muted small">{{ $rooms->count() }} ruang chat</span>
    </div>

    <div class="d-flex flex-column" style="gap:12px">
        @forelse($rooms as $room)
            @php($last = $room->latestMessage)
            <a href="{{ route('customer.pesan.room', $room) }}" class="chat-room-card {{ $room->unread_count > 0 ? 'has-unread' : '' }}">
                @if($room->produk?->foto)
                    <img src="{{ asset($room->produk->foto) }}" alt="{{ $room->produk->nama_produk }}" class="chat-room-thumb">
                @else
                    <div class="chat-room-thumb d-flex align-items-center justify-content-center bg-light muted">?</div>
                @endif
                <div class="flex-grow-1" style="min-width:0">
                    <div class="d-flex justify-content-between align-items-start" style="gap:8px">
                        <div style="min-width:0">
                            <div class="font-weight-bold text-truncate" style="font-size:15px">{{ $room->produk?->nama_produk ?? 'Produk #' . $room->produk_id }}</div>
                            <div class="small" style="color:#C2410C;font-weight:600">
                                Rp {{ number_format($room->produk?->harga ?? 0, 0, ',', '.') }}
                                <span class="muted font-weight-normal">· ID #{{ $room->produk_id }}</span>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <div class="small muted">{{ $last ? $last->created_at->format('d/m/Y H:i') : $room->created_at->format('d/m/Y H:i') }}</div>
                            @if($room->unread_count > 0)
                                <span class="chat-unread-dot mt-1">{{ $room->unread_count }} baru</span>
                            @endif
                        </div>
                    </div>
                    <div class="small muted text-truncate mt-1">
                        @if($last)
                            <strong>{{ $last->pengirim === 'admin' ? 'Admin' : 'Anda' }}:</strong> {{ \Illuminate\Support\Str::limit($last->isi, 90) }}
                        @else
                            Belum ada pesan. Klik untuk mulai bertanya tentang produk ini.
                        @endif
                    </div>
                </div>
            </a>
        @empty
            <div class="text-center py-5">
                <p class="muted mb-2">Belum ada riwayat percakapan produk.</p>
                <p class="small muted mb-0">Pilih produk di atas atau klik tombol <strong>Tanya Admin tentang Produk Ini</strong> pada halaman detail produk.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
