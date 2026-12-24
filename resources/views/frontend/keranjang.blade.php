@extends('frontend.layout')
@section('title', 'Keranjang Belanja | TokoOnline')
@section('content')
<div class="my-4">
    <div class="section-head">
        <div>
            <h1 class="catalog-title" style="font-size:26px">Keranjang Belanja</h1>
            <p class="section-sub">{{ $items->count() }} jenis produk tersimpan di keranjang Anda.</p>
        </div>
        <a href="{{ route('katalog.produk') }}" class="btn btn-outline-info btn-sm">← Lanjut Belanja</a>
    </div>

    @if($items->isEmpty())
        <div class="panel text-center py-5">
            <p class="muted mb-3">Keranjang belanja Anda masih kosong.</p>
            <a href="{{ route('katalog.produk') }}" class="btn btn-primary">Jelajahi Produk</a>
        </div>
    @else
        <div class="row">
            <div class="col-lg-8">
                <div class="panel">
                    <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                        <label class="mb-0 d-flex align-items-center" style="gap:8px;cursor:pointer">
                            <input type="checkbox" id="check-all" checked>
                            <span>Pilih Semua ({{ $items->count() }})</span>
                        </label>
                        <span class="small muted">Centang produk untuk menghitung total</span>
                    </div>

                    @foreach($items as $item)
                        @php($subtotal = $item->produk->harga * $item->qty)
                        <div class="d-flex align-items-start flex-wrap pb-3 mb-3 {{ !$loop->last ? 'border-bottom' : '' }}" style="gap:14px">
                            <input type="checkbox" class="cart-check mt-2" checked
                                data-subtotal="{{ $subtotal }}"
                                data-qty="{{ $item->qty }}"
                                data-checkout-url="{{ route('checkout.create', ['produk' => $item->produk, 'qty' => $item->qty]) }}"
                                aria-label="Pilih {{ $item->produk->nama_produk }}">
                            <a href="{{ route('katalog.show', $item->produk) }}">
                                <img src="{{ asset($item->produk->foto) }}" alt="{{ $item->produk->nama_produk }}" style="width:76px;height:76px;object-fit:cover;border-radius:10px;border:1px solid #EEEEEE">
                            </a>
                            <div class="flex-grow-1" style="min-width:0">
                                <span class="overline-tag d-block">{{ $item->produk->kategori?->nama_kategori }}</span>
                                <a href="{{ route('katalog.show', $item->produk) }}" class="d-block font-weight-bold text-dark" style="font-size:15px">{{ $item->produk->nama_produk }}</a>
                                <div class="price" style="font-size:16px">Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</div>
                                <small class="muted">Stok tersedia: {{ $item->produk->stok }} unit</small>
                            </div>
                            <div class="d-flex flex-column align-items-end" style="gap:8px">
                                <form method="POST" action="{{ route('keranjang.update', $item) }}" class="d-flex align-items-center mb-0" style="gap:6px">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="qty" value="{{ $item->qty }}" min="1" max="{{ max(1, $item->produk->stok) }}" class="form-control form-control-sm" style="width:72px;min-height:34px" aria-label="Jumlah" onchange="this.form.submit()">
                                </form>
                                <div class="d-flex align-items-center" style="gap:10px">
                                    <a href="{{ route('checkout.create', ['produk' => $item->produk, 'qty' => $item->qty]) }}" class="btn btn-primary btn-sm">Checkout</a>
                                    <form method="POST" action="{{ route('keranjang.destroy', $item) }}" class="mb-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-4">
                <div class="panel" style="position:sticky;top:84px">
                    <h5>Ringkasan Belanja</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="muted">Total Produk Dipilih</span>
                        <strong id="cart-selected-qty">0 unit</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="muted">Subtotal</span>
                        <strong id="cart-subtotal">Rp 0</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <strong>Total Pembayaran</strong>
                        <strong id="cart-total" class="price" style="font-size:22px">Rp 0</strong>
                    </div>
                    <a id="cart-checkout-btn" href="#" class="btn btn-primary btn-block py-2">Lanjut ke Checkout</a>
                    <p class="small muted text-center mt-2 mb-0">Ongkir &amp; proteksi dihitung pada halaman checkout.</p>
                </div>
            </div>
        </div>

        <script>
        (function () {
            const checkAll = document.getElementById('check-all');
            const checks = Array.from(document.querySelectorAll('.cart-check'));
            const qtyEl = document.getElementById('cart-selected-qty');
            const subEl = document.getElementById('cart-subtotal');
            const totEl = document.getElementById('cart-total');
            const btn = document.getElementById('cart-checkout-btn');

            function rupiah(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }

            function sync() {
                let sum = 0, qty = 0, firstUrl = null;
                checks.forEach(function (c) {
                    if (c.checked) {
                        sum += parseFloat(c.dataset.subtotal || 0);
                        qty += parseInt(c.dataset.qty || 0, 10);
                        if (!firstUrl) firstUrl = c.dataset.checkoutUrl;
                    }
                });
                qtyEl.textContent = qty + ' unit';
                subEl.textContent = rupiah(sum);
                totEl.textContent = rupiah(sum);
                if (firstUrl) {
                    btn.href = firstUrl;
                    btn.classList.remove('disabled');
                } else {
                    btn.href = '#';
                    btn.classList.add('disabled');
                }
                checkAll.checked = checks.length > 0 && checks.every(c => c.checked);
            }

            checkAll.addEventListener('change', function () {
                checks.forEach(c => c.checked = checkAll.checked);
                sync();
            });
            checks.forEach(c => c.addEventListener('change', sync));
            sync();
        })();
        </script>
    @endif
</div>
@endsection
