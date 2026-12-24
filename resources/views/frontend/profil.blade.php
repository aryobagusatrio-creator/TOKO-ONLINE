@extends('frontend.layout')
@section('title', 'Profil Saya | TokoOnline')
@section('content')
<div class="my-4">
    <div class="section-head">
        <div>
            <h1 class="catalog-title" style="font-size:26px">Profil Pengguna</h1>
            <p class="section-sub">Kelola informasi akun, alamat pengiriman, dan pantau aktivitas belanja Anda.</p>
        </div>
        <a href="{{ route('customer.pesanan.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua Pesanan</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
    @endif

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="panel text-center">
                @if($user->foto)
                    <img src="{{ asset($user->foto) }}" alt="{{ $user->nama }}" class="avatar mx-auto mb-3" style="width:88px;height:88px">
                @else
                    <span class="avatar mx-auto mb-3" style="width:88px;height:88px;font-size:32px">{{ strtoupper(substr($user->nama, 0, 1)) }}</span>
                @endif
                <h5 class="mb-1">{{ $user->nama }}</h5>
                <div class="small muted mb-2">{{ $user->email }}</div>
                <span class="badge badge-info mb-3">{{ $user->role_label }}</span>
                <hr>
                <div class="row text-center">
                    <div class="col-4">
                        <strong style="font-size:18px;display:block">{{ $totalPesanan }}</strong>
                        <small class="muted">Pesanan</small>
                    </div>
                    <div class="col-4">
                        <strong style="font-size:18px;display:block">{{ $totalWishlist }}</strong>
                        <small class="muted">Wishlist</small>
                    </div>
                    <div class="col-4">
                        <strong style="font-size:18px;display:block">{{ $totalKeranjang }}</strong>
                        <small class="muted">Keranjang</small>
                    </div>
                </div>
                <hr>
                <div class="d-flex flex-column" style="gap:8px">
                    <a href="{{ route('customer.pesanan.index') }}" class="btn btn-outline-primary btn-sm btn-block">Riwayat Pesanan ({{ $pesananSelesai }} selesai)</a>
                    <a href="{{ route('wishlist.index') }}" class="btn btn-outline-secondary btn-sm btn-block">Wishlist Saya</a>
                    <a href="{{ route('customer.pesan.index') }}" class="btn btn-outline-info btn-sm btn-block">Tanya Admin</a>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="panel mb-4">
                <h5>Pengaturan Akun</h5>
                <form method="POST" action="{{ route('customer.profil.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="nama">Nama Lengkap</label>
                            <input id="nama" name="nama" type="text" class="form-control" value="{{ old('nama', $user->nama) }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="email">Email</label>
                            <input id="email" type="email" class="form-control" value="{{ $user->email }}" disabled>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="hp">Nomor Telepon</label>
                            <input id="hp" name="hp" type="tel" class="form-control" value="{{ old('hp', $user->hp) }}" pattern="[0-9]{10,13}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="foto">Foto Profil (Opsional)</label>
                            <input id="foto" name="foto" type="file" class="form-control-file" accept="image/jpeg,image/png,image/webp">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat Utama</label>
                        <textarea id="alamat" name="alamat" rows="2" class="form-control" placeholder="Alamat lengkap pengiriman">{{ old('alamat', $user->alamat) }}</textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="password">Password Baru (kosongkan jika tidak diubah)</label>
                            <input id="password" name="password" type="password" class="form-control" minlength="8" autocomplete="new-password">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="password_confirmation">Konfirmasi Password Baru</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>

            <div class="panel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Pesanan Terbaru</h5>
                    <a href="{{ route('customer.pesanan.index') }}" class="small font-weight-bold">Lihat semua</a>
                </div>
                @forelse($recentOrders as $ord)
                    <div class="d-flex justify-content-between align-items-center flex-wrap py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="gap:10px">
                        <div>
                            <strong class="code-mono">{{ $ord->kode_pesanan }}</strong> · {{ $ord->produk?->nama_produk ?? '-' }} ({{ $ord->qty }}×)
                            <div class="small muted">{{ $ord->created_at->format('d M Y, H:i') }} · Rp {{ number_format($ord->total, 0, ',', '.') }}</div>
                        </div>
                        <div class="d-flex align-items-center" style="gap:8px">
                            <span class="badge {{ $ord->sudah_diterima ? 'badge-success' : 'badge-info' }}">{{ $ord->status === 'sudah_dibayar' ? $ord->status_pengiriman_label : 'Belum Dibayar' }}</span>
                            <a href="{{ route('pengiriman.show', $ord->kode_pesanan) }}" class="btn btn-sm btn-outline-primary">Lacak</a>
                        </div>
                    </div>
                @empty
                    <p class="muted mb-0">Belum ada riwayat pesanan.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
