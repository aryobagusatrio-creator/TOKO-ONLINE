@extends('backend.layout')
@section('title','Kelola Produk & Stok')
@section('content')
@php($isSuperAdmin = (string) auth()->user()->role === '1')
<div class="page-head">
    <div>
        <h1 class="page-title">Produk & Stok</h1>
        <span class="muted">Kelola katalog, harga, dan stok produk.</span>
    </div>
    <a class="btn btn-primary" href="{{ route('backend.produk.create') }}">+ Tambah Produk</a>
</div>

<form class="panel mb-4" method="GET" action="{{ route('backend.produk.index') }}">
    <div class="form-row align-items-end">
        <div class="form-group col-md-3 mb-md-0">
            <label for="kategori_id">Kategori</label>
            <select class="form-control" id="kategori_id" name="kategori_id">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $kat)
                    <option value="{{ $kat->id }}" @selected((string)$filters['kategori_id'] === (string)$kat->id)>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group {{ $isSuperAdmin ? 'col-md-2' : 'col-md-3' }} mb-md-0">
            <label for="status">Status</label>
            <select class="form-control" id="status" name="status">
                <option value="">Semua Status</option>
                <option value="1" @selected($filters['status'] === '1')>Aktif</option>
                <option value="0" @selected($filters['status'] === '0')>Nonaktif</option>
            </select>
        </div>
        <div class="form-group {{ $isSuperAdmin ? 'col-md-3' : 'col-md-4' }} mb-md-0">
            <label for="stok">Kondisi Stok</label>
            <select class="form-control" id="stok" name="stok">
                <option value="">Semua Stok</option>
                <option value="habis" @selected($filters['stok'] === 'habis')>Habis (0)</option>
                <option value="menipis" @selected($filters['stok'] === 'menipis')>Menipis (1–5)</option>
                <option value="tersedia" @selected($filters['stok'] === 'tersedia')>Tersedia (&gt; 5)</option>
            </select>
        </div>
        @if($isSuperAdmin)
            <div class="form-group col-md-2 mb-md-0">
                <label for="user_id">Pengelola</label>
                <select class="form-control" id="user_id" name="user_id">
                    <option value="">Semua Pengelola</option>
                    @foreach($pengelolaList as $petugas)
                        <option value="{{ $petugas->id }}" @selected((string)$filters['user_id'] === (string)$petugas->id)>{{ $petugas->nama }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="form-group col-md-2 mb-0 d-flex" style="gap:6px">
            <button class="btn btn-info" type="submit">Filter</button>
            <a class="btn btn-secondary" href="{{ route('backend.produk.index') }}">Reset</a>
        </div>
    </div>
</form>

<div class="panel">
    <div class="table-responsive">
        <table class="datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    @if($isSuperAdmin)<th>Pengelola</th>@endif
                    <th class="no-sort">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><img class="thumb" src="{{ asset($row->foto) }}" alt=""></td>
                        <td>{{ $row->nama_produk }}</td>
                        <td>{{ $row->kategori->nama_kategori }}</td>
                        <td><span class="badge {{ $row->status?'badge-success':'badge-secondary' }}">{{ $row->status?'Aktif':'Nonaktif' }}</span></td>
                        <td data-order="{{ $row->harga }}">Rp {{ number_format($row->harga,0,',','.') }}</td>
                        <td data-order="{{ $row->stok }}">
                            @if($row->stok===0)
                                <span class="badge badge-danger">Habis (0)</span>
                            @elseif($row->stok<=5)
                                <span class="badge badge-warning">Menipis ({{ $row->stok }})</span>
                            @else
                                <span class="badge badge-success">{{ $row->stok }} unit</span>
                            @endif
                        </td>
                        @if($isSuperAdmin)<td>{{ $row->user->nama }}</td>@endif
                        <td>
                            <div class="actions">
                                <a class="btn btn-info btn-sm" href="{{ route('backend.produk.edit',$row) }}">Ubah</a>
                                <form class="delete-form" method="POST" action="{{ route('backend.produk.destroy',$row) }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
