<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <meta name="theme-color" content="#0f141b">
    <title>Register | TokoOnline</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
</head>
<body class="login-body">
    <div class="di-wrap">
        <nav class="dynamic-island" aria-label="Navigasi atas">
            <div class="di-bar">
                <a class="di-brand" href="{{ route('katalog') }}"><span class="brand-icon">T</span><span>TokoOnline</span></a>
                <span class="di-status"><span class="di-dot"></span><span>Register</span></span>
                <div class="di-actions">
                    <a href="{{ route('login') }}" class="di-pill-btn">Login</a>
                    <a href="{{ route('katalog') }}" class="di-pill-btn primary">Katalog</a>
                </div>
            </div>
        </nav>
    </div>
    <div class="login-card">
        <a class="brand" href="{{ route('katalog') }}"><span class="brand-icon">T</span>TokoOnline</a>
        <h1>Daftar akun</h1>
        <p>Lengkapi data di bawah untuk membuat akun.</p>
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        <form method="POST" action="{{ route('register.process') }}">
            @csrf
            <div class="form-group">
                <label for="nama">Nama</label>
                <input name="nama" id="nama" type="text" class="form-control" placeholder="Masukkan nama lengkap" value="{{ old('nama') }}" autocomplete="name" required>
            </div>
            <div class="form-group">
                <label for="email">Gmail</label>
                <input name="email" id="email" type="email" class="form-control" placeholder="nama@gmail.com" value="{{ old('email') }}" autocomplete="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input name="password" id="password" type="password" class="form-control" placeholder="Minimal 8 karakter" minlength="8" autocomplete="new-password" required>
            </div>
            <div class="form-group">
                <label for="hp">No. Telp</label>
                <input name="hp" id="hp" type="tel" class="form-control" placeholder="081234567890" value="{{ old('hp') }}" pattern="[0-9]{10,13}" autocomplete="tel" required>
                <small class="form-text text-muted">10–13 digit angka tanpa spasi.</small>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" id="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" autocomplete="street-address" required>{{ old('alamat') }}</textarea>
            </div>
            <button class="btn btn-primary btn-block mt-4">Register</button>
        </form>
        <div class="mt-3 text-center"><a href="{{ route('login') }}">← Kembali ke login</a></div>
    </div>
</body>
</html>
