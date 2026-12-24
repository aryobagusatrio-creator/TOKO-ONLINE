@extends('frontend.layout')
@section('title', 'Katalog Produk | TokoOnline')
@section('content')
<div class="my-4">
    <div class="section-head">
        <div>
            <h1 class="catalog-title" style="font-size:26px">Katalog Produk</h1>
            <p class="section-sub">Temukan {{ $rows->total() }} produk pilihan sesuai kebutuhan dan anggaran Anda.</p>
        </div>
        @if(request()->hasAny(['q', 'kategori', 'min_harga', 'max_harga', 'sort']))
            <a href="{{ route('katalog.produk') }}" class="btn btn-sm btn-outline-secondary">Reset Semua Filter</a>
        @endif
    </div>

    <form class="filterbar" action="{{ route('katalog.produk') }}" method="GET">
        <div class="form-row align-items-end">
            <div class="form-group col-md-3 mb-2 mb-md-0">
                <label for="q">Cari Produk</label>
                <input id="q" class="form-control" name="q" placeholder="Nama produk..." value="{{ request('q') }}">
            </div>
            <div class="form-group col-md-2 mb-2 mb-md-0">
                <label for="kategori">Kategori</label>
                <select id="kategori" class="form-control" name="kategori">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}" @selected((string) request('kategori') === (string) $k->id)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-6 col-md-2 mb-2 mb-md-0">
                <label for="min_harga">Harga Min</label>
                <input id="min_harga" type="number" min="0" class="form-control" name="min_harga" placeholder="Rp 0" value="{{ request('min_harga') }}">
            </div>
            <div class="form-group col-6 col-md-2 mb-2 mb-md-0">
                <label for="max_harga">Harga Maks</label>
                <input id="max_harga" type="number" min="0" class="form-control" name="max_harga" placeholder="Maksimal" value="{{ request('max_harga') }}">
            </div>
            <div class="form-group col-md-2 mb-2 mb-md-0">
                <label for="sort">Urutkan</label>
                <select id="sort" class="form-control" name="sort">
                    <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Terbaru</option>
                    <option value="harga_asc" @selected(request('sort') === 'harga_asc')>Harga Terendah</option>
                    <option value="harga_desc" @selected(request('sort') === 'harga_desc')>Harga Tertinggi</option>
                    <option value="rating" @selected(request('sort') === 'rating')>Rating Tertinggi</option>
                </select>
            </div>
            <div class="form-group col-md-1 mb-0">
                <button type="submit" class="btn btn-primary btn-block" style="min-height:42px">Cari</button>
            </div>
        </div>
    </form>

    <div class="row">
        @forelse($rows as $row)
            <div class="col-6 col-md-4 col-lg-3 mb-4">
                @include('frontend.partials.product_card', ['row' => $row, 'wishlistIds' => $wishlistIds])
            </div>
        @empty
            <div class="col-12">
                <div class="panel text-center py-5">
                    <p class="muted mb-3">Tidak ada produk yang ditemukan dengan filter tersebut.</p>
                    <a href="{{ route('katalog.produk') }}" class="btn btn-primary">Lihat Semua Produk</a>
                </div>
            </div>
        @endforelse
    </div>

    {{ $rows->links() }}
</div>
@endsection
