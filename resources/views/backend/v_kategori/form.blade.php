@extends('backend.layout')
@section('title',$row->exists?'Ubah Kategori':'Tambah Kategori')
@section('content')
<div class="page-head"><h1 class="page-title">{{ $row->exists?'Ubah Kategori':'Tambah Kategori' }}</h1><a href="{{ route('backend.kategori.index') }}">← Kembali</a></div>
<form class="panel" method="POST" action="{{ $row->exists?route('backend.kategori.update',$row):route('backend.kategori.store') }}">@csrf @if($row->exists) @method('PUT') @endif
<div class="form-group"><label for="nama_kategori">Nama kategori</label><input class="form-control" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori',$row->nama_kategori) }}" required placeholder="Contoh: Audio"></div><hr><button class="btn btn-primary">Simpan</button> <a class="btn btn-secondary" href="{{ route('backend.kategori.index') }}">Batal</a></form>
@endsection
