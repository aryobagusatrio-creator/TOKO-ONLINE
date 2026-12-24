@extends('frontend.layout')
@section('title',$row->nama_produk.' | TokoOnline')
@section('content')
@php
    $isCustomer = auth()->check() && (string) auth()->user()->role === '2';
    $openReviewForm = $errors->hasAny(['rating', 'ulasan', 'foto', 'video', 'pesanan_id']);
@endphp
<style>
    .rating-summary-box { background: #FFFBF5; border: 1px solid #D6D3D1; border-radius: 8px; padding: 20px; }
    .rating-big { font-family: var(--font-display); font-size: 40px; font-weight: 700; line-height: 1; color: #1C1917; }
    .star-bar-track { height: 8px; background: #E7E5E4; border-radius: 4px; overflow: hidden; flex: 1; }
    .star-bar-fill { height: 100%; background: #D4A373; border-radius: 4px; }
    .verified-badge { display: inline-flex; align-items: center; gap: 4px; background: #DCFCE7; color: #166534; border: 1px solid #BBF7D0; border-radius: 4px; padding: 2px 8px; font-size: 11px; font-weight: 600; }
    .star-picker { display: inline-flex; flex-direction: row-reverse; gap: 4px; }
    .star-picker input { display: none; }
    .star-picker label { font-size: 28px; color: #D6D3D1; cursor: pointer; margin: 0; line-height: 1; transition: color .12s; }
    .star-picker input:checked ~ label,
    .star-picker label:hover,
    .star-picker label:hover ~ label { color: #C2410C; }
</style>

<div class="my-4"><a href="{{ route('katalog') }}">← Kembali ke katalog</a></div>
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>@endif

<div class="panel mb-4">
    <div class="row">
        <div class="col-md-6">
            <img id="main-image" class="detail-image" src="{{ asset($row->foto) }}" alt="{{ $row->nama_produk }}">
            <div class="d-flex mt-3 flex-wrap" style="gap:8px">
                @foreach(collect([$row->foto])->merge($row->fotos->pluck('foto')) as $photo)
                    <button type="button" class="btn p-0" onclick="document.getElementById('main-image').src=this.firstElementChild.src"><img class="thumb" src="{{ asset($photo) }}" alt="Foto produk"></button>
                @endforeach
            </div>
        </div>
        <div class="col-md-6 pt-3 pt-md-4">
            <span class="overline-tag">{{ $row->kategori->nama_kategori }}</span>
            <h1 class="mt-2" style="font-size:clamp(24px,6vw,36px);font-weight:600;line-height:1.25">{{ $row->nama_produk }}</h1>
            <div class="mb-2">
                @if($totalUlasan > 0)
                    <span style="color:#f59e0b;font-size:16px">{!! str_repeat('★', (int) round($avgRating)) . str_repeat('☆', 5 - (int) round($avgRating)) !!}</span>
                    <strong class="ml-1">{{ number_format($avgRating, 1) }}</strong>
                    <span class="muted small">({{ $totalUlasan }} ulasan)</span>
                @else
                    <span class="muted small">Belum ada ulasan</span>
                @endif
            </div>
            <p class="price mb-3" style="font-size:clamp(22px,5.5vw,30px)">Rp {{ number_format($row->harga,0,',','.') }}</p>
            <span class="badge {{ $row->stok?'badge-success':'badge-secondary' }}">{{ $row->stok?'Tersedia':'Stok habis' }}</span>
            <hr>
            <h5 class="mb-2">Detail produk</h5>
            <div class="detail-desc">{!! \App\Helpers\DetailHelper::clean($row->detail) !!}</div>
            <p class="muted">Stok: {{ $row->stok }} unit · Berat: {{ $row->berat }} kg</p>
            @if($row->stok > 0)
                <form method="GET" action="{{ route('checkout.create',$row) }}" class="mt-3">
                    <div class="form-row align-items-end">
                        <div class="col-4 col-sm-3">
                            <label for="qty" class="small mb-1">Jumlah</label>
                            <input type="number" id="qty" name="qty" class="form-control" value="1" min="1" max="{{ $row->stok }}" required>
                        </div>
                        <div class="col-8 col-sm-9">
                            <button type="submit" class="btn btn-primary btn-block" style="min-height:42px">Beli &amp; Bayar Sekarang</button>
                        </div>
                    </div>
                </form>
                @if($isCustomer)
                    <div class="d-flex flex-wrap mt-2" style="gap:8px">
                        <form method="POST" action="{{ route('keranjang.store', $row) }}" class="flex-grow-1 mb-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-block">+ Tambah ke Keranjang</button>
                        </form>
                        <form method="POST" action="{{ route('wishlist.toggle', $row) }}" class="mb-0">
                            @csrf
                            <button type="submit" class="btn {{ $isWished ? 'btn-danger' : 'btn-outline-secondary' }}">{{ $isWished ? '♥ Di Wishlist' : '♡ Wishlist' }}</button>
                        </form>
                    </div>
                @endif
                @guest
                    <p class="small text-muted mt-2 mb-0">Anda harus <a href="{{ route('login') }}">login ke akun user</a> terlebih dahulu untuk melakukan pembayaran.</p>
                @endguest
            @else
                <button type="button" class="btn btn-secondary btn-block mt-3" disabled>Stok Habis</button>
            @endif
            <div class="d-flex flex-wrap mt-3" style="gap:8px">
                @if($isCustomer)
                    <a href="{{ route('customer.pesan.index', ['produk_id' => $row->id]) }}" class="btn btn-info">Tanya Admin tentang Produk Ini</a>
                @elseif(!auth()->check())
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary">Login untuk Tanya Admin</a>
                @endif
                <a href="{{ route('katalog') }}" class="btn btn-outline-info">Lihat produk lainnya</a>
            </div>
        </div>
    </div>
</div>

{{-- RATING & ULASAN PRODUK --}}
<div class="panel" id="ulasan">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap:10px">
        <div>
            <h4 class="mb-0">Rating &amp; Ulasan Produk</h4>
            <span class="muted small">Ulasan dari pembeli terverifikasi yang telah menerima produk ini.</span>
        </div>
        @if($canReview)
            <button type="button" id="btn-berikan-penilaian" class="btn btn-primary">★ Berikan Penilaian</button>
        @endif
    </div>

    {{-- RINGKASAN RATING & DISTRIBUSI BINTANG 1-5 --}}
    <div class="rating-summary-box mb-4">
        <div class="row align-items-center">
            <div class="col-md-4 text-center mb-3 mb-md-0 border-md-right">
                <div class="rating-big">{{ number_format($avgRating, 1) }}<span style="font-size:18px;font-weight:500;color:#64748b"> / 5</span></div>
                <div class="my-1" style="color:#f59e0b;font-size:22px">
                    {!! str_repeat('★', (int) round($avgRating)) . str_repeat('☆', 5 - (int) round($avgRating)) !!}
                </div>
                <div class="small muted">{{ number_format($totalUlasan, 0, ',', '.') }} ulasan</div>
            </div>
            <div class="col-md-8">
                @foreach($distribusi as $bintang => $stat)
                    <div class="d-flex align-items-center mb-1" style="gap:10px">
                        <span class="small font-weight-bold" style="width:68px;white-space:nowrap">{{ $bintang }} Bintang</span>
                        <div class="star-bar-track">
                            <div class="star-bar-fill" style="width:{{ $stat['persen'] }}%"></div>
                        </div>
                        <span class="small muted text-right" style="width:42px">{{ $stat['jumlah'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- FORMULIR PENILAIAN (HANYA UNTUK PEMBELI YANG SUDAH MENERIMA PRODUK & BELUM MENGULAS TRANSAKSI TSB) --}}
    @if($canReview)
        <div id="review-form-wrap" class="border rounded p-3 p-md-4 mb-4" style="background:#f8fafc;{{ $openReviewForm ? '' : 'display:none' }}">
            <h5 class="mb-3">Formulir Penilaian Produk</h5>
            <form method="POST" action="{{ route('review.store', $row) }}" enctype="multipart/form-data" id="review-form">
                @csrf
                @if($eligibleOrders->count() > 1)
                    <div class="form-group">
                        <label for="pesanan_id">Pilih Transaksi yang Akan Diulas</label>
                        <select id="pesanan_id" name="pesanan_id" class="form-control" required>
                            @foreach($eligibleOrders as $ord)
                                <option value="{{ $ord->id }}" @selected((string) old('pesanan_id') === (string) $ord->id)>
                                    {{ $ord->kode_pesanan }} · Diterima ({{ $ord->created_at->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="pesanan_id" value="{{ $eligibleOrders->first()->id }}">
                @endif

                <div class="form-group">
                    <label class="d-block mb-1">A. Rating Produk <span class="text-danger">*</span></label>
                    <div class="star-picker" role="radiogroup" aria-label="Pilih rating bintang 1 sampai 5">
                        @for($i = 5; $i >= 1; $i--)
                            <input type="radio" id="star-{{ $i }}" name="rating" value="{{ $i }}" @checked((int) old('rating') === $i) required>
                            <label for="star-{{ $i }}" title="{{ $i }} Bintang">★</label>
                        @endfor
                    </div>
                    <div class="small muted mt-1">Pilih 1 sampai 5 bintang sesuai kepuasan Anda.</div>
                </div>

                <div class="form-group">
                    <label for="ulasan-text">B. Ulasan Produk (Opsional)</label>
                    <textarea id="ulasan-text" name="ulasan" rows="4" maxlength="1000" class="form-control" placeholder="Ceritakan pengalaman Anda menggunakan produk ini (opsional, maksimal 1.000 karakter)...">{{ old('ulasan') }}</textarea>
                    <div class="d-flex justify-content-between small muted mt-1">
                        <span>Opsional · Maksimal 1.000 karakter</span>
                        <span id="ulasan-counter">0 / 1000</span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="foto-review">C. Foto Produk (Opsional)</label>
                        <input id="foto-review" type="file" name="foto" class="form-control-file" accept="image/jpeg,image/png,image/webp">
                        <small class="muted">JPG, PNG, WEBP · Maks. 4 MB</small>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="video-review">Video Produk (Opsional)</label>
                        <input id="video-review" type="file" name="video" class="form-control-file" accept="video/mp4,video/webm">
                        <small class="muted">MP4, WEBM · Maks. 20 MB</small>
                    </div>
                </div>

                <div class="d-flex flex-wrap mt-2" style="gap:8px">
                    <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                    <button type="button" id="btn-batal-penilaian" class="btn btn-secondary">Batalkan</button>
                </div>
            </form>
        </div>
    @endif

    {{-- FILTER ULASAN --}}
    @if($totalUlasan > 0)
        <div class="mp-tabs mb-3">
            <a href="{{ route('katalog.show', $row) }}#ulasan" class="mp-tab {{ !$filterBintang && !$filterMedia ? 'active' : '' }}">Semua ({{ $totalUlasan }})</a>
            <a href="{{ route('katalog.show', [$row, 'media' => 1]) }}#ulasan" class="mp-tab {{ $filterMedia ? 'active' : '' }}">Dengan Foto/Video</a>
            @for($b = 5; $b >= 1; $b--)
                <a href="{{ route('katalog.show', [$row, 'bintang' => $b]) }}#ulasan" class="mp-tab {{ (string) $filterBintang === (string) $b ? 'active' : '' }}">{{ $b }} ★ ({{ $distribusi[$b]['jumlah'] }})</a>
            @endfor
        </div>
    @endif

    {{-- DAFTAR ULASAN PELANGGAN --}}
    @forelse($reviews as $rev)
        <div class="border-top pt-3 mt-3">
            <div class="d-flex justify-content-between align-items-start flex-wrap" style="gap:6px">
                <div>
                    <strong>{{ $rev->user?->nama ?? 'Pembeli' }}</strong>
                    @if($rev->verified_purchase && $rev->pesanan_id)
                        <span class="verified-badge ml-1">✓ Pembelian Terverifikasi</span>
                    @endif
                    <div class="mt-1" style="color:#f59e0b;font-size:15px">
                        {!! str_repeat('★', $rev->rating) . str_repeat('☆', 5 - $rev->rating) !!}
                        <span class="muted small ml-1">({{ $rev->rating }}/5)</span>
                    </div>
                </div>
                <small class="muted">{{ $rev->created_at->format('d M Y, H:i') }} WIB</small>
            </div>
            @if(filled($rev->ulasan))
                <p class="mt-2 mb-2" style="white-space:pre-line">{{ $rev->ulasan }}</p>
            @endif
            @if($rev->foto || $rev->video)
                <div class="d-flex flex-wrap align-items-start mt-2" style="gap:10px">
                    @if($rev->foto)
                        <a href="{{ asset($rev->foto) }}" target="_blank" rel="noopener">
                            <img src="{{ asset($rev->foto) }}" alt="Foto ulasan" style="width:100px;height:100px;object-fit:cover;border-radius:8px;border:1px solid #d5dde5">
                        </a>
                    @endif
                    @if($rev->video)
                        <video controls style="max-width:220px;max-height:140px;border-radius:8px;border:1px solid #d5dde5;background:#000">
                            <source src="{{ asset($rev->video) }}">
                        </video>
                    @endif
                </div>
            @endif
        </div>
    @empty
        <p class="muted text-center py-4 mb-0">Belum ada ulasan untuk produk ini.</p>
    @endforelse
</div>

@if($canReview)
<script>
(function () {
    const openBtn = document.getElementById('btn-berikan-penilaian');
    const cancelBtn = document.getElementById('btn-batal-penilaian');
    const wrap = document.getElementById('review-form-wrap');
    const form = document.getElementById('review-form');
    const textarea = document.getElementById('ulasan-text');
    const counter = document.getElementById('ulasan-counter');

    function updateCount() {
        if (textarea && counter) {
            counter.textContent = textarea.value.length + ' / 1000';
        }
    }

    if (openBtn && wrap) {
        openBtn.addEventListener('click', function () {
            wrap.style.display = 'block';
            wrap.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    }
    if (cancelBtn && wrap) {
        cancelBtn.addEventListener('click', function () {
            wrap.style.display = 'none';
            if (form) form.reset();
            updateCount();
        });
    }
    if (textarea) {
        textarea.addEventListener('input', updateCount);
        updateCount();
    }
    if (window.location.hash === '#tulis-ulasan' && wrap) {
        wrap.style.display = 'block';
    }
})();
</script>
@endif
@endsection
