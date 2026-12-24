@extends('frontend.layout')
@section('title', 'Chat · ' . ($produk?->nama_produk ?? 'Produk') . ' | TokoOnline')
@section('content')
<style>
    .chat-box { background: #FFFBF5; border: 1px solid #E7E5E4; border-radius: 8px; padding: 16px; max-height: 440px; overflow-y: auto; }
    .bubble { max-width: 78%; padding: 12px 14px; border-radius: 8px; font-size: 14px; line-height: 1.5; }
    .bubble-me { background: #C2410C; color: #FFFFFF; }
    .bubble-admin { background: #FFFFFF; color: #1C1917; border: 1px solid #D6D3D1; }
    .bubble-meta { font-size: 12px; opacity: 0.85; margin-bottom: 4px; }
</style>

<div class="my-4 d-flex justify-content-between align-items-center flex-wrap" style="gap:10px">
    <a href="{{ route('customer.pesan.index') }}">← Kembali ke Daftar Chat Produk</a>
    <span class="muted small">Ruang Chat #{{ $room->id }}</span>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
@endif

{{-- IDENTITAS CHAT PRODUK --}}
<div class="panel mb-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap:14px">
        <div class="d-flex align-items-center" style="gap:14px">
            @if($produk?->foto)
                <img src="{{ asset($produk->foto) }}" alt="{{ $produk->nama_produk }}" style="width:72px;height:72px;object-fit:cover;border-radius:10px;border:1px solid #e2e8f0">
            @endif
            <div>
                <span class="badge badge-light border mb-1">ID Produk: #{{ $room->produk_id }}</span>
                <h1 class="mb-1" style="font-size:20px;font-weight:700">{{ $produk?->nama_produk ?? 'Produk #' . $room->produk_id }}</h1>
                <div class="price" style="font-size:18px">Rp {{ number_format($produk?->harga ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
        @if($produk && $produk->status)
            <a href="{{ route('katalog.show', $produk) }}" class="btn btn-sm btn-outline-info">Lihat Detail Produk</a>
        @endif
    </div>
</div>

{{-- RUANG CHAT KHUSUS PRODUK INI --}}
<div class="panel">
    <div id="chat-scroll-box" class="chat-box mb-3">
        @forelse($messages as $msg)
            @php($isMe = $msg->pengirim === 'pengguna')
            <div class="d-flex mb-3 {{ $isMe ? 'justify-content-end' : 'justify-content-start' }}">
                <div class="bubble {{ $isMe ? 'bubble-me' : 'bubble-admin' }}">
                    <div class="bubble-meta d-flex align-items-center flex-wrap" style="gap:6px">
                        <strong>{{ $isMe ? 'Anda (Pengguna)' : (($msg->sender?->nama ?? 'Admin') . ' (Admin)') }}</strong>
                        <span>· {{ $msg->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div style="white-space:pre-line">{{ $msg->isi }}</div>
                    @if($msg->foto)
                        <div class="mt-2">
                            <a href="{{ asset($msg->foto) }}" target="_blank" rel="noopener">
                                <img src="{{ asset($msg->foto) }}" alt="Foto lampiran" style="max-width:240px;max-height:200px;border-radius:8px;object-fit:cover;border:1px solid rgba(255,255,255,0.25)">
                            </a>
                        </div>
                    @endif
                    @if($msg->video)
                        <div class="mt-2">
                            <video controls preload="metadata" style="max-width:280px;max-height:220px;border-radius:8px;background:#000">
                                <source src="{{ asset($msg->video) }}">
                                Browser Anda tidak mendukung pemutar video.
                            </video>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="muted text-center my-4 mb-0">Belum ada pesan di ruang chat produk ini. Tulis pesan Anda kepada Admin di bawah.</p>
        @endforelse
    </div>

    <form method="POST" action="{{ route('customer.pesan.send', $room) }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group mb-2">
            <label for="isi" class="small font-weight-bold">Tulis pesan untuk produk {{ $produk?->nama_produk ?? '' }}</label>
            <textarea id="isi" name="isi" rows="3" class="form-control" placeholder="Tulis pesan Anda tentang produk ini..." required>{{ old('isi') }}</textarea>
        </div>

        <div class="form-row mb-3">
            <div class="form-group col-md-6 mb-2 mb-md-0">
                <label for="foto" class="small font-weight-bold">Lampiran Foto (Opsional)</label>
                <input type="file" id="foto" name="foto" class="form-control-file" accept="image/jpeg,image/png,image/webp">
                <small class="muted d-block">Format JPG/PNG/WEBP, maks. 5 MB.</small>
                <img id="preview-foto" alt="Preview foto" class="mt-2" style="display:none;max-width:180px;max-height:130px;border-radius:8px;object-fit:cover;border:1px solid #D6D3D1">
            </div>
            <div class="form-group col-md-6 mb-0">
                <label for="video" class="small font-weight-bold">Lampiran Video (Opsional)</label>
                <input type="file" id="video" name="video" class="form-control-file" accept="video/mp4,video/webm,video/quicktime,video/x-matroska">
                <small class="muted d-block">Format MP4/WEBM/MOV/MKV, maks. 25 MB.</small>
                <video id="preview-video" controls class="mt-2" style="display:none;max-width:220px;max-height:140px;border-radius:8px;background:#000"></video>
            </div>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">Kirim Pesan</button>
        </div>
    </form>
</div>

<script>
(function () {
    const box = document.getElementById('chat-scroll-box');
    if (box) box.scrollTop = box.scrollHeight;

    const fotoInput = document.getElementById('foto');
    const fotoPreview = document.getElementById('preview-foto');
    if (fotoInput && fotoPreview) {
        fotoInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                fotoPreview.src = URL.createObjectURL(this.files[0]);
                fotoPreview.style.display = 'block';
            } else {
                fotoPreview.style.display = 'none';
            }
        });
    }

    const videoInput = document.getElementById('video');
    const videoPreview = document.getElementById('preview-video');
    if (videoInput && videoPreview) {
        videoInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                videoPreview.src = URL.createObjectURL(this.files[0]);
                videoPreview.style.display = 'block';
            } else {
                videoPreview.style.display = 'none';
            }
        });
    }
})();
</script>
@endsection
