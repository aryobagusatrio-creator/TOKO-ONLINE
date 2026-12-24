@php
    $avg = isset($row->reviews_avg_rating) ? round((float) $row->reviews_avg_rating, 1) : 0;
    $revCount = (int) ($row->reviews_count ?? 0);
    $isWished = isset($wishlistIds) && in_array($row->id, $wishlistIds, true);
    $isCustomerCard = auth()->check() && (string) auth()->user()->role === '2';
@endphp
<div class="product-card">
    <div class="product-media">
        <a href="{{ route('katalog.show', $row) }}">
            <img src="{{ asset($row->foto) }}" alt="{{ $row->nama_produk }}" width="400" height="300" loading="lazy">
        </a>
        <div class="product-badges">
            @if($row->stok === 0)
                <span class="badge badge-secondary">Habis</span>
            @elseif($row->created_at && $row->created_at->gte(now()->subDays(7)))
                <span class="badge badge-info">Terbaru</span>
            @endif
        </div>
        @if($isCustomerCard)
            <form method="POST" action="{{ route('wishlist.toggle', $row) }}" class="mb-0">
                @csrf
                <button type="submit" class="wish-fab {{ $isWished ? 'active' : '' }}" title="{{ $isWished ? 'Hapus dari Wishlist' : 'Tambah ke Wishlist' }}" aria-label="{{ $isWished ? 'Hapus dari Wishlist' : 'Tambah ke Wishlist' }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="{{ $isWished ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                </button>
            </form>
        @endif
    </div>
    <div class="product-info">
        <span class="overline-tag">{{ $row->kategori?->nama_kategori ?? '-' }}</span>
        <a href="{{ route('katalog.show', $row) }}" class="product-title">{{ $row->nama_produk }}</a>
        <div class="small mb-2" style="min-height:18px">
            @if($revCount > 0)
                <span style="color:#B45309" aria-hidden="true">★</span>
                <strong>{{ number_format($avg, 1) }}</strong>
                <span class="muted">({{ $revCount }} ulasan)</span>
            @else
                <span class="muted">Belum ada ulasan</span>
            @endif
        </div>
        <div class="product-card-footer">
            <div class="price">Rp {{ number_format($row->harga, 0, ',', '.') }}</div>
            @if($isCustomerCard && $row->stok > 0)
                <form method="POST" action="{{ route('keranjang.store', $row) }}" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-sm" title="Tambah ke Keranjang" aria-label="Tambah {{ $row->nama_produk }} ke Keranjang">+ Keranjang</button>
                </form>
            @endif
        </div>
    </div>
</div>
