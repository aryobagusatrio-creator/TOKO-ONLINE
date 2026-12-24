<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <meta name="theme-color" content="#C2410C">
    <title>@yield('title','TokoOnline · Katalog Pilihan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Open+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
</head>
<body class="catalog-body">
    @php
        $isPetugas = auth()->check() && in_array((string) auth()->user()->role, ['0', '1'], true);
        $isCustomer = auth()->check() && !$isPetugas;
        $navKategori = \App\Models\Kategori::orderBy('nama_kategori')->get();
        $cartCount = $isCustomer ? (int) \App\Models\Keranjang::where('user_id', auth()->id())->sum('qty') : 0;
        $wishCount = $isCustomer ? \App\Models\Wishlist::where('user_id', auth()->id())->count() : 0;
        $unreadNotif = $isCustomer ? \App\Models\Notifikasi::where('user_id', auth()->id())->where('is_read', false)->count() : 0;
    @endphp

    {{-- STICKY MARKETPLACE NAVBAR --}}
    <header class="mp-header" id="mp-header">
        <div class="mp-nav-inner">
            <a class="mp-brand" href="{{ route('katalog') }}">
                <span class="brand-icon">T</span>
                <span>TokoOnline</span>
            </a>

            <nav class="mp-nav-links" aria-label="Navigasi utama">
                <a href="{{ route('katalog') }}" class="mp-nav-link {{ request()->routeIs('katalog') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('katalog.produk') }}" class="mp-nav-link {{ request()->routeIs('katalog.produk') ? 'active' : '' }}">Produk</a>
                <div class="mp-dropdown left" data-dropdown>
                    <button type="button" class="mp-nav-link" data-dropdown-toggle aria-expanded="false">
                        Kategori
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="mp-dropdown-menu">
                        <a href="{{ route('katalog.produk') }}" class="mp-dd-item"><strong>Semua Kategori</strong></a>
                        <div class="mp-dd-divider"></div>
                        @foreach($navKategori as $nk)
                            <a href="{{ route('katalog.produk', ['kategori' => $nk->id]) }}" class="mp-dd-item">{{ $nk->nama_kategori }}</a>
                        @endforeach
                    </div>
                </div>
            </nav>

            <form class="mp-search" action="{{ route('katalog.produk') }}" method="GET">
                <input type="search" name="q" placeholder="Cari produk, headphone, keyboard..." value="{{ request('q') }}" aria-label="Cari produk">
                <button type="submit" aria-label="Cari">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </button>
            </form>

            <div class="mp-actions">
                <button type="button" id="mp-mobile-cat-btn" class="mp-mobile-menu-btn" aria-label="Buka menu kategori" aria-expanded="false" aria-controls="mp-mobile-drawer">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    <span>Menu</span>
                </button>
                @if($isCustomer)
                    <a href="{{ route('keranjang.index') }}" class="mp-icon-btn d-none d-md-inline-flex" title="Keranjang Belanja" aria-label="Keranjang Belanja">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                        @if($cartCount > 0)<span class="mp-badge">{{ $cartCount }}</span>@endif
                    </a>
                    <a href="{{ route('wishlist.index') }}" class="mp-icon-btn d-none d-md-inline-flex" title="Wishlist" aria-label="Wishlist">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                        @if($wishCount > 0)<span class="mp-badge">{{ $wishCount }}</span>@endif
                    </a>
                    <a href="{{ route('customer.notifikasi.index') }}" class="mp-icon-btn" title="Notifikasi" aria-label="Notifikasi">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                        @if($unreadNotif > 0)<span class="mp-badge">{{ $unreadNotif }}</span>@endif
                    </a>
                @endif

                @auth
                    <div class="mp-dropdown" data-dropdown>
                        <button type="button" class="mp-nav-link" data-dropdown-toggle aria-expanded="false" style="padding:4px 8px">
                            @if(auth()->user()->foto)
                                <img class="avatar" src="{{ asset(auth()->user()->foto) }}" alt="" style="width:32px;height:32px">
                            @else
                                <span class="avatar" style="width:32px;height:32px;font-size:12px">{{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}</span>
                            @endif
                            <span class="d-none d-lg-inline" style="max-width:110px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ strtok(auth()->user()->nama, ' ') }}</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div class="mp-dropdown-menu">
                            <div class="px-3 py-2">
                                <div class="font-weight-bold" style="font-size:13.5px">{{ auth()->user()->nama }}</div>
                                <small class="muted">{{ auth()->user()->role_label }}</small>
                            </div>
                            <div class="mp-dd-divider"></div>
                            @if($isPetugas)
                                <a href="{{ route('backend.beranda') }}" class="mp-dd-item">Dashboard Admin</a>
                            @else
                                <a href="{{ route('customer.profil.index') }}" class="mp-dd-item">Profil Saya</a>
                                <a href="{{ route('customer.pesanan.index') }}" class="mp-dd-item">Pesanan Saya</a>
                                <a href="{{ route('keranjang.index') }}" class="mp-dd-item">Keranjang @if($cartCount > 0)<span class="badge badge-info">{{ $cartCount }}</span>@endif</a>
                                <a href="{{ route('wishlist.index') }}" class="mp-dd-item">Wishlist @if($wishCount > 0)<span class="badge badge-secondary">{{ $wishCount }}</span>@endif</a>
                                <a href="{{ route('customer.pesan.index') }}" class="mp-dd-item">Pesan</a>
                            @endif
                            <div class="mp-dd-divider"></div>
                            <form method="POST" action="{{ route('logout') }}" class="mb-0">
                                @csrf
                                <button type="submit" class="mp-dd-item text-danger">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm d-none d-sm-inline-block">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- TOAST NOTIFICATION --}}
    @if(session('success'))
        <div class="mp-toast success" id="mp-toast" role="status">
            <span style="color:#4ADE80;font-weight:700">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @elseif(session('error'))
        <div class="mp-toast error" id="mp-toast" role="alert">
            <span style="color:#F87171;font-weight:700">!</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <main class="catalog-wrap flex-grow-1">@yield('content')</main>

    {{-- PROFESSIONAL FOOTER --}}
    <footer class="mp-footer mt-5">
        <div class="catalog-wrap">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <a class="mp-brand mb-3" href="{{ route('katalog') }}">
                        <span class="brand-icon">T</span>
                        <span>TokoOnline</span>
                    </a>
                    <p class="small mb-3" style="max-width:300px">Marketplace perlengkapan digital modern dengan pengalaman belanja bersih, aman, transparan, dan pengiriman terlacak.</p>
                    <div class="small muted">Email: halo@tokoonline.id · Telp: (021) 800-1234</div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 mb-4">
                    <h6>Navigasi</h6>
                    <ul>
                        <li><a href="{{ route('katalog') }}">Beranda</a></li>
                        <li><a href="{{ route('katalog.produk') }}">Semua Produk</a></li>
                        @foreach($navKategori->take(3) as $fk)
                            <li><a href="{{ route('katalog.produk', ['kategori' => $fk->id]) }}">{{ $fk->nama_kategori }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-6 col-md-4 col-lg-3 mb-4">
                    <h6>Layanan Pelanggan</h6>
                    <ul>
                        @if($isCustomer)
                            <li><a href="{{ route('customer.pesanan.index') }}">Pesanan &amp; Lacak Paket</a></li>
                            <li><a href="{{ route('customer.pesan.index') }}">Tanya Admin</a></li>
                            <li><a href="{{ route('customer.profil.index') }}">Pengaturan Akun</a></li>
                            <li><a href="{{ route('wishlist.index') }}">Wishlist Saya</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Masuk Akun</a></li>
                            <li><a href="{{ route('register') }}">Daftar Pelanggan</a></li>
                            <li><a href="{{ route('katalog.produk') }}">Katalog Produk</a></li>
                        @endif
                    </ul>
                </div>
                <div class="col-md-4 col-lg-3 mb-4">
                    <h6>Kebijakan &amp; Media Sosial</h6>
                    <ul>
                        <li><span>Garansi Produk Original</span></li>
                        <li><span>Proteksi Pengiriman Aman</span></li>
                        <li><span>Privasi &amp; Ketentuan Layanan</span></li>
                        <li class="mt-2"><strong>Instagram · TikTok · YouTube</strong></li>
                    </ul>
                </div>
            </div>
            <div class="mp-footer-bottom d-flex justify-content-between flex-wrap" style="gap:8px">
                <span>&copy; {{ date('Y') }} TokoOnline. Seluruh hak cipta dilindungi.</span>
                <span>Proyek Web Programming II · Modern E-Commerce</span>
            </div>
        </div>
    </footer>

    {{-- MOBILE CATEGORY & MENU DRAWER --}}
    <div id="mp-mobile-backdrop" class="mp-mobile-backdrop" aria-hidden="true"></div>
    <aside id="mp-mobile-drawer" class="mp-mobile-drawer" aria-label="Menu mobile">
        <div class="mp-mobile-drawer-head">
            <strong style="font-family:var(--font-display);font-size:18px">Menu TokoOnline</strong>
            <button type="button" id="mp-mobile-close-btn" class="mp-icon-btn" aria-label="Tutup menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="mp-mobile-drawer-body">
            <div class="overline-tag mb-2">Kategori Produk</div>
            <div class="mp-mobile-list mb-4">
                <a href="{{ route('katalog.produk') }}" class="mp-mobile-link">Semua Produk</a>
                @foreach($navKategori as $nk)
                    <a href="{{ route('katalog.produk', ['kategori' => $nk->id]) }}" class="mp-mobile-link">{{ $nk->nama_kategori }}</a>
                @endforeach
            </div>

            <div class="overline-tag mb-2">Akun &amp; Layanan</div>
            <div class="mp-mobile-list">
                @if($isCustomer)
                    <a href="{{ route('wishlist.index') }}" class="mp-mobile-link">Wishlist Saya @if($wishCount > 0)<span class="badge badge-info">{{ $wishCount }}</span>@endif</a>
                    <a href="{{ route('customer.pesan.index') }}" class="mp-mobile-link">Pesan</a>
                    <a href="{{ route('customer.notifikasi.index') }}" class="mp-mobile-link">Notifikasi @if($unreadNotif > 0)<span class="badge badge-primary">{{ $unreadNotif }}</span>@endif</a>
                    <a href="{{ route('customer.profil.index') }}" class="mp-mobile-link">Profil Saya</a>
                @elseif($isPetugas)
                    <a href="{{ route('backend.beranda') }}" class="mp-mobile-link">Dashboard Admin</a>
                @else
                    <a href="{{ route('login') }}" class="mp-mobile-link">Masuk Akun</a>
                    <a href="{{ route('register') }}" class="mp-mobile-link">Daftar Akun Baru</a>
                @endif
            </div>
        </div>
    </aside>

    {{-- MOBILE BOTTOM NAVIGATION --}}
    <nav class="mobile-dock" aria-label="Menu bawah mobile">
        <a href="{{ route('katalog') }}" class="dock-item {{ request()->routeIs('katalog') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span>Beranda</span>
        </a>
        <a href="{{ route('katalog.produk') }}" class="dock-item {{ request()->routeIs('katalog.produk') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            <span>Produk</span>
        </a>
        @if($isCustomer)
            <a href="{{ route('keranjang.index') }}" class="dock-item {{ request()->routeIs('keranjang.*') ? 'active' : '' }}">
                <span class="dock-icon-wrap">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                    @if($cartCount > 0)<span class="dock-badge">{{ $cartCount }}</span>@endif
                </span>
                <span>Keranjang</span>
            </a>
            <a href="{{ route('customer.pesanan.index') }}" class="dock-item {{ request()->routeIs('customer.pesanan.*') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/></svg>
                <span>Pesanan</span>
            </a>
            <a href="{{ route('customer.profil.index') }}" class="dock-item {{ request()->routeIs('customer.profil.*') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span>Profil</span>
            </a>
        @elseif($isPetugas)
            <a href="{{ route('backend.beranda') }}" class="dock-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/></svg>
                <span>Admin</span>
            </a>
        @else
            <a href="{{ route('login') }}" class="dock-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>
                <span>Masuk</span>
            </a>
        @endif
    </nav>

    <script>
    (function () {
        const header = document.getElementById('mp-header');
        window.addEventListener('scroll', function () {
            if (header) header.classList.toggle('is-scrolled', window.scrollY > 10);
        }, { passive: true });

        document.querySelectorAll('[data-dropdown]').forEach(function (dd) {
            const btn = dd.querySelector('[data-dropdown-toggle]');
            if (!btn) return;
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isOpen = dd.classList.contains('open');
                document.querySelectorAll('[data-dropdown].open').forEach(function (o) { o.classList.remove('open'); });
                dd.classList.toggle('open', !isOpen);
                btn.setAttribute('aria-expanded', !isOpen ? 'true' : 'false');
            });
        });
        document.addEventListener('click', function () {
            document.querySelectorAll('[data-dropdown].open').forEach(function (o) {
                o.classList.remove('open');
                const t = o.querySelector('[data-dropdown-toggle]');
                if (t) t.setAttribute('aria-expanded', 'false');
            });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('[data-dropdown].open').forEach(function (o) {
                    o.classList.remove('open');
                    const t = o.querySelector('[data-dropdown-toggle]');
                    if (t) {
                        t.setAttribute('aria-expanded', 'false');
                        t.focus();
                    }
                });
                closeMobileDrawer(true);
            }
        });

        const mobileBtn = document.getElementById('mp-mobile-cat-btn');
        const mobileClose = document.getElementById('mp-mobile-close-btn');
        const mobileDrawer = document.getElementById('mp-mobile-drawer');
        const mobileBackdrop = document.getElementById('mp-mobile-backdrop');

        function setMobileDrawer(open, restoreFocus) {
            if (!mobileDrawer || !mobileBackdrop || !mobileBtn) return;
            mobileDrawer.classList.toggle('open', open);
            mobileBackdrop.classList.toggle('show', open);
            mobileBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.style.overflow = open ? 'hidden' : '';
            if (!open && restoreFocus) mobileBtn.focus();
        }
        function closeMobileDrawer(restoreFocus) {
            if (mobileDrawer && mobileDrawer.classList.contains('open')) {
                setMobileDrawer(false, restoreFocus);
            }
        }
        if (mobileBtn) mobileBtn.addEventListener('click', function () { setMobileDrawer(!mobileDrawer.classList.contains('open'), false); });
        if (mobileClose) mobileClose.addEventListener('click', function () { setMobileDrawer(false, true); });
        if (mobileBackdrop) mobileBackdrop.addEventListener('click', function () { setMobileDrawer(false, false); });

        const toast = document.getElementById('mp-toast');
        if (toast) {
            setTimeout(function () {
                toast.style.transition = 'opacity .3s ease, transform .3s ease';
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-8px)';
                setTimeout(function () { toast.remove(); }, 320);
            }, 3400);
        }
    })();
    </script>
</body>
</html>
