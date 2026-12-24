@extends('frontend.layout')
@section('title', 'TokoOnline · Katalog Pilihan')
@section('content')
@unless($isFiltering)
    {{-- A. HERO SECTION --}}
    <section class="hero-modern">
        <div class="hero-modern-content">
            <h1>Perlengkapan pilihan untuk kebutuhan harian Anda.</h1>
            <p>Temukan produk audio, keyboard, dan aksesori dengan detail bahan yang jelas, ulasan pembeli terverifikasi, serta pelacakan pengiriman yang transparan.</p>
            <div class="d-flex flex-wrap" style="gap:12px">
                <a href="{{ route('katalog.produk') }}" class="btn btn-primary">Lihat Katalog Produk</a>
                <a href="#kategori" class="btn btn-outline-primary">Telusuri Kategori</a>
            </div>
        </div>
        <div class="hero-modern-visual">
            <img src="{{ asset($heroProduk?->foto ?? 'images/headphone.jpg') }}" alt="{{ $heroProduk?->nama_produk ?? 'Produk Unggulan TokoOnline' }}" width="600" height="450" fetchpriority="high">
        </div>
    </section>

    {{-- B. KATEGORI PRODUK --}}
    <section id="kategori" class="mb-5">
        <div class="section-head">
            <div>
                <h2 class="catalog-title">Kategori Produk</h2>
                <p class="section-sub">Jelajahi produk pilihan berdasarkan kategori favorit Anda.</p>
            </div>
            <a href="{{ route('katalog.produk') }}" class="small font-weight-bold">Lihat semua</a>
        </div>
        <div class="cat-grid">
            @foreach($kategori as $kat)
                <a href="{{ route('katalog.produk', ['kategori' => $kat->id]) }}" class="cat-card">
                    <span class="cat-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
                    </span>
                    <strong style="font-size:14px">{{ $kat->nama_kategori }}</strong>
                    <small class="muted">{{ $kat->produk_count }} produk</small>
                </a>
            @endforeach
        </div>
    </section>

    {{-- C. PRODUK UNGGULAN --}}
    @if($unggulan->isNotEmpty())
        <section class="mb-5">
            <div class="section-head">
                <div>
                    <h2 class="catalog-title">Produk Unggulan</h2>
                    <p class="section-sub">Pilihan dengan stok siap kirim dan kualitas terjaga.</p>
                </div>
                <a href="{{ route('katalog.produk', ['sort' => 'rating']) }}" class="small font-weight-bold">Lihat semua</a>
            </div>
            <div class="row">
                @foreach($unggulan as $row)
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        @include('frontend.partials.product_card', ['row' => $row, 'wishlistIds' => $wishlistIds])
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- F. BANNER INFORMASI PENGIRIMAN --}}
    <section class="promo-banner">
        <div>
            <span class="overline-tag d-block mb-2">Pengiriman Terlacak</span>
            <h3 class="mb-2">Pantau perjalanan paket dalam 10 tahapan pengiriman</h3>
            <p class="mb-0">Tersedia opsi proteksi kerusakan, pilihan kurir Instant, Same Day, dan Reguler, serta ruang Tanya Admin per produk.</p>
        </div>
        <a href="{{ route('katalog.produk') }}" class="btn btn-primary">Mulai Belanja</a>
    </section>

    {{-- D. PRODUK TERBARU --}}
    @if($terbaru->isNotEmpty())
        <section class="mb-5">
            <div class="section-head">
                <div>
                    <h2 class="catalog-title">Produk Terbaru</h2>
                    <p class="section-sub">Koleksi paling baru yang masuk di katalog kami.</p>
                </div>
                <a href="{{ route('katalog.produk', ['sort' => 'terbaru']) }}" class="small font-weight-bold">Lihat semua</a>
            </div>
            <div class="row">
                @foreach($terbaru as $row)
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        @include('frontend.partials.product_card', ['row' => $row, 'wishlistIds' => $wishlistIds])
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- E. PRODUK TERLARIS --}}
    @if($terlaris->isNotEmpty())
        <section class="mb-5">
            <div class="section-head">
                <div>
                    <h2 class="catalog-title">Produk Terlaris</h2>
                    <p class="section-sub">Produk yang paling banyak dibeli berdasarkan transaksi pelanggan.</p>
                </div>
                <a href="{{ route('katalog.produk') }}" class="small font-weight-bold">Lihat semua</a>
            </div>
            <div class="row">
                @foreach($terlaris as $row)
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        @include('frontend.partials.product_card', ['row' => $row, 'wishlistIds' => $wishlistIds])
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endunless

{{-- KATALOG LENGKAP / HASIL PENCARIAN --}}
<section id="produk" class="{{ $isFiltering ? 'mt-4' : '' }}">
    <div class="section-head">
        <div>
            <h2 class="catalog-title">{{ $isFiltering ? 'Hasil Pencarian Produk' : 'Semua Produk' }}</h2>
            <p class="section-sub">Menampilkan {{ $rows->total() }} produk tersedia</p>
        </div>
        @if($isFiltering)
            <a href="{{ route('katalog') }}" class="btn btn-sm btn-outline-secondary">Reset Filter</a>
        @endif
    </div>

    <div class="row">
        @forelse($rows as $row)
            <div class="col-6 col-md-4 col-lg-3 mb-4">
                @include('frontend.partials.product_card', ['row' => $row, 'wishlistIds' => $wishlistIds])
            </div>
        @empty
            <div class="col-12">
                <div class="panel text-center py-5">
                    <p class="muted mb-3">Tidak ada produk yang cocok dengan pencarian Anda.</p>
                    <a href="{{ route('katalog') }}" class="btn btn-primary">Lihat Semua Produk</a>
                </div>
            </div>
        @endforelse
    </div>

    {{ $rows->links() }}
</section>
@endsection
