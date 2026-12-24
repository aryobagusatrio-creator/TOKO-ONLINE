@extends('frontend.layout')
@section('title', 'Wishlist Saya | TokoOnline')
@section('content')
<div class="my-4">
    <div class="section-head">
        <div>
            <h1 class="catalog-title" style="font-size:26px">Wishlist Saya</h1>
            <p class="section-sub">{{ $rows->count() }} produk yang Anda simpan untuk dibeli nanti.</p>
        </div>
        <a href="{{ route('katalog.produk') }}" class="btn btn-outline-info btn-sm">Jelajahi Produk</a>
    </div>

    <div class="row">
        @forelse($rows as $row)
            <div class="col-6 col-md-4 col-lg-3 mb-4">
                @include('frontend.partials.product_card', ['row' => $row, 'wishlistIds' => $wishlistIds])
            </div>
        @empty
            <div class="col-12">
                <div class="panel text-center py-5">
                    <p class="muted mb-3">Wishlist Anda masih kosong.</p>
                    <a href="{{ route('katalog.produk') }}" class="btn btn-primary">Cari Produk Favorit</a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
