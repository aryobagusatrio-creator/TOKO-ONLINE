<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <meta name="theme-color" content="#1C1917">
    <title>@yield('title') | TokoOnline Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Open+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
</head>
@php
    $isSuperAdmin = (string) auth()->user()->role === '1';
    $navPesananAktif = \App\Models\Pesanan::where('status', 'sudah_dibayar')->where('status_pengiriman', '!=', 'diterima')->count();
    $navPesanBaru = \App\Models\Pesan::where('pengirim', 'pengguna')->where('is_read', false)->count();
@endphp
<body class="backend-body {{ $isSuperAdmin ? 'role-superadmin' : 'role-admin' }}">
    <div id="sidebar-backdrop" class="sidebar-backdrop" aria-hidden="true"></div>

    <header class="topbar">
        <div class="d-flex align-items-center" style="gap:10px">
            <button type="button" id="mobile-menu-btn" class="mobile-toggle" aria-label="Buka menu navigasi" aria-expanded="false">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <a class="brand" href="{{ route('backend.beranda') }}">
                <span class="brand-icon">T</span>
                <span>TokoOnline</span>
            </a>
            <span class="role-pill {{ $isSuperAdmin ? 'is-super' : 'is-staff' }} d-none d-md-inline-flex">
                {{ auth()->user()->role_label }}
            </span>
        </div>

        <div class="topprofile">
            <a href="{{ route('katalog') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary d-none d-md-inline-flex">Lihat Katalog</a>
            @if(auth()->user()->foto)
                <img class="avatar" src="{{ asset(auth()->user()->foto) }}" alt="Foto {{ auth()->user()->nama }}">
            @else
                <span class="avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}</span>
            @endif
            <div class="profile-name">
                <strong>{{ auth()->user()->nama }}</strong>
                <div class="profile-role">{{ auth()->user()->role_label }}</div>
            </div>
            <form method="POST" action="{{ route('backend.logout') }}" class="mb-0">
                @csrf
                <button class="btn btn-sm btn-outline-danger" type="submit">Keluar</button>
            </form>
        </div>
    </header>

    <aside class="sidebar" aria-label="Navigasi Admin">
        <div class="sidebar-role-card {{ $isSuperAdmin ? 'is-super' : 'is-staff' }}">
            <div class="sidebar-role-label">{{ $isSuperAdmin ? 'Akses Penuh' : 'Operasional Toko' }}</div>
            <div class="sidebar-role-name">{{ auth()->user()->role_label }}</div>
            <div class="sidebar-role-email">{{ auth()->user()->email }}</div>
        </div>

        <div class="side-caption">Menu Utama</div>
        <a class="side-link {{ request()->routeIs('backend.beranda') ? 'active' : '' }}" href="{{ route('backend.beranda') }}">
            <span class="nav-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
            </span>
            <span>Dashboard</span>
        </a>
        <a class="side-link {{ request()->routeIs('backend.user.*') ? 'active' : '' }}" href="{{ route('backend.user.index') }}">
            <span class="nav-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span>
            <span>User</span>
        </a>

        <div class="side-caption">Produk &amp; Stok</div>
        <a class="side-link {{ request()->routeIs('backend.kategori.*') ? 'active' : '' }}" href="{{ route('backend.kategori.index') }}">
            <span class="nav-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"/></svg>
            </span>
            <span>Kategori</span>
        </a>
        <a class="side-link {{ request()->routeIs('backend.produk.*') ? 'active' : '' }}" href="{{ route('backend.produk.index') }}">
            <span class="nav-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
            </span>
            <span>Produk &amp; Stok</span>
        </a>

        <div class="side-caption">Monitoring</div>
        <a class="side-link {{ request()->routeIs('backend.pemesanan.*') ? 'active' : '' }}" href="{{ route('backend.pemesanan.index') }}">
            <span class="nav-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13" rx="2"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </span>
            <span class="flex-grow-1">Pemesanan</span>
            @if($navPesananAktif > 0)
                <span class="side-badge">{{ $navPesananAktif }}</span>
            @endif
        </a>
        <a class="side-link {{ request()->routeIs('backend.transaksi.*') ? 'active' : '' }}" href="{{ route('backend.transaksi.index') }}">
            <span class="nav-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            </span>
            <span>Riwayat Transaksi</span>
        </a>
        <a class="side-link {{ request()->routeIs('backend.pesan.*') ? 'active' : '' }}" href="{{ route('backend.pesan.index') }}">
            <span class="nav-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </span>
            <span class="flex-grow-1">Pesan Customer</span>
            @if($navPesanBaru > 0)
                <span class="side-badge is-alert">{{ $navPesanBaru }}</span>
            @endif
        </a>
        <a class="side-link {{ request()->routeIs('backend.review.*') ? 'active' : '' }}" href="{{ route('backend.review.index') }}">
            <span class="nav-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            </span>
            <span>Ulasan Produk</span>
        </a>
        <a class="side-link {{ request()->routeIs('backend.log.*') ? 'active' : '' }}" href="{{ route('backend.log.index') }}">
            <span class="nav-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            </span>
            <span>Log Aktivitas</span>
        </a>

        <div class="side-caption">Laporan</div>
        <a class="side-link {{ request()->routeIs('backend.laporan.*user') ? 'active' : '' }}" href="{{ route('backend.laporan.formuser') }}">
            <span class="nav-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
            </span>
            <span>Laporan User</span>
        </a>
        <a class="side-link {{ request()->routeIs('backend.laporan.*produk') ? 'active' : '' }}" href="{{ route('backend.laporan.formproduk') }}">
            <span class="nav-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><rect x="7" y="10" width="3" height="7"/><rect x="12" y="6" width="3" height="11"/><rect x="17" y="13" width="3" height="4"/></svg>
            </span>
            <span>Laporan Produk</span>
        </a>
        <a class="side-link {{ request()->routeIs('backend.laporan.*penjualan') ? 'active' : '' }}" href="{{ route('backend.laporan.formpenjualan') }}">
            <span class="nav-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </span>
            <span>Laporan Penjualan</span>
        </a>

        <div class="side-caption">Toko</div>
        <a class="side-link" href="{{ route('katalog') }}" target="_blank" rel="noopener">
            <span class="nav-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </span>
            <span>Buka Katalog</span>
        </a>
    </aside>

    <main class="main">
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data Anda.</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')

        <footer class="footer">TokoOnline Admin Console · Web Programming II</footer>
    </main>

    <script src="{{ asset('assets/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/sweetalert2.min.js') }}"></script>
    <script>
    $(function () {
        $('.datatable').DataTable({
            order: [],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_–_END_ dari _TOTAL_ data",
                infoEmpty: "Belum ada data",
                zeroRecords: "Data tidak ditemukan",
                emptyTable: "Belum ada data",
                paginate: { previous: "Sebelumnya", next: "Berikutnya" }
            },
            columnDefs: [{ targets: 'no-sort', orderable: false }]
        });
    });

    document.querySelectorAll('form.delete-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Hapus data?',
                text: 'Data yang dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC2626',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then(function (r) {
                if (r.isConfirmed) form.submit();
            });
        });
    });

    document.querySelectorAll('input[data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            const target = document.querySelector(input.dataset.preview);
            if (input.files[0] && target) {
                target.src = URL.createObjectURL(input.files[0]);
                target.style.display = 'block';
                const placeholder = target.parentElement.querySelector('.placeholder-photo');
                if (placeholder) placeholder.style.display = 'none';
            }
        });
    });

    (function () {
        const btn = document.getElementById('mobile-menu-btn');
        const sb = document.querySelector('.sidebar');
        const bd = document.getElementById('sidebar-backdrop');
        if (!btn || !sb || !bd) return;
        const setOpen = function (open) {
            sb.classList.toggle('open', open);
            bd.classList.toggle('show', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        };
        btn.addEventListener('click', function () { setOpen(!sb.classList.contains('open')); });
        bd.addEventListener('click', function () { setOpen(false); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && sb.classList.contains('open')) {
                setOpen(false);
                btn.focus();
            }
        });
    })();

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: @json(session('success')),
            timer: 1800,
            showConfirmButton: false
        });
    @endif
    </script>
    @stack('scripts')
</body>
</html>
