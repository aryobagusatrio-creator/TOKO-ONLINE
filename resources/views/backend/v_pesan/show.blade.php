@extends('backend.layout')
@section('title', 'Chat · ' . ($produk?->nama_produk ?? 'Produk'))
@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Chat · {{ $customer?->nama ?? 'Customer' }}</h1>
        <span class="muted">Ruang Chat #{{ $room->id }} · {{ $customer?->email }} · {{ $customer?->hp }}</span>
    </div>
    <a href="{{ route('backend.pesan.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="panel mb-3">
    <div class="d-flex align-items-center" style="gap:14px">
        @if($produk?->foto)
            <img src="{{ asset($produk->foto) }}" alt="{{ $produk->nama_produk }}" style="width:68px;height:68px;object-fit:cover;border-radius:10px;border:1px solid #e2e8f0">
        @endif
        <div>
            <span class="badge badge-light border mb-1">ID Produk: #{{ $room->produk_id }}</span>
            <div style="font-size:18px;font-weight:700">{{ $produk?->nama_produk ?? 'Produk #' . $room->produk_id }}</div>
            <div style="color:#C2410C;font-weight:700">Rp {{ number_format($produk?->harga ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="panel">
    <div id="backend-chat-box" class="border rounded p-3 mb-3" style="background:#FFFBF5;border-color:#E7E5E4;max-height:420px;overflow-y:auto">
        @forelse($messages as $msg)
            @php($isFromCustomer = $msg->pengirim === 'pengguna')
            <div class="d-flex mb-3 {{ $isFromCustomer ? 'justify-content-start' : 'justify-content-end' }}">
                <div class="p-3 rounded" style="max-width:78%;border-radius:8px;{{ $isFromCustomer ? 'background:#FFFFFF;border:1px solid #D6D3D1;color:#1C1917' : 'background:#C2410C;color:#FFFFFF' }}">
                    <div class="small mb-1 d-flex align-items-center flex-wrap" style="opacity:0.9;gap:6px">
                        <strong>{{ $msg->sender?->nama ?? '-' }} ({{ $isFromCustomer ? 'Pengguna' : 'Admin' }})</strong>
                        <span>· {{ $msg->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div style="white-space:pre-line">{{ $msg->isi }}</div>
                    @if($msg->foto)
                        <div class="mt-2">
                            <a href="{{ asset($msg->foto) }}" target="_blank" rel="noopener">
                                <img src="{{ asset($msg->foto) }}" alt="Foto lampiran pesan" style="max-width:260px;max-height:200px;border-radius:8px;object-fit:cover;border:1px solid #D6D3D1">
                            </a>
                        </div>
                    @endif
                    @if($msg->video)
                        <div class="mt-2">
                            <video controls preload="metadata" style="max-width:300px;max-height:220px;border-radius:8px;background:#000">
                                <source src="{{ asset($msg->video) }}">
                                Browser Anda tidak mendukung pemutar video.
                            </video>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="muted text-center my-4">Belum ada pesan di ruang chat ini.</p>
        @endforelse
    </div>

    <form method="POST" action="{{ route('backend.pesan.reply', $room) }}">
        @csrf
        <div class="form-group">
            <label for="isi">Balas pesan untuk produk {{ $produk?->nama_produk }}</label>
            <textarea id="isi" name="isi" rows="3" class="form-control" placeholder="Tulis balasan untuk customer..." required>{{ old('isi') }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Kirim Balasan</button>
    </form>
</div>
@push('scripts')
<script>
(function(){const box=document.getElementById('backend-chat-box');if(box)box.scrollTop=box.scrollHeight;})();
</script>
@endpush
@endsection
