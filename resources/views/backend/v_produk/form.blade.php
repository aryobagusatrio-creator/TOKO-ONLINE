@extends('backend.layout')
@section('title',$row->exists?'Ubah Produk':'Tambah Produk')
@section('content')
<div class="page-head"><h1 class="page-title">{{ $row->exists?'Ubah Produk':'Tambah Produk' }}</h1><a href="{{ route('backend.produk.index') }}">← Kembali</a></div>
<form class="panel" method="POST" enctype="multipart/form-data" action="{{ $row->exists?route('backend.produk.update',$row):route('backend.produk.store') }}">@csrf @if($row->exists) @method('PUT') @endif
<div class="row"><div class="col-md-4 mb-4"><label>Foto utama</label><div><img id="preview" class="image-preview mb-2" style="{{ $row->foto?'':'display:none' }}" src="{{ $row->foto?asset($row->foto):'' }}" alt="Preview">@unless($row->foto)<div class="placeholder-photo mb-2">Pilih foto produk</div>@endunless</div><input class="form-control-file" type="file" accept="image/jpeg,image/png,image/webp" name="foto" data-preview="#preview" {{ $row->exists?'':'required' }}><small class="muted">JPG, PNG, WEBP · Maks. 4 MB</small></div>
<div class="col-md-8"><div class="form-group"><label for="kategori_id">Kategori</label><select class="form-control" id="kategori_id" name="kategori_id" required><option value="">Pilih kategori</option>@foreach($kategori as $k)<option value="{{ $k->id }}" @selected((string)old('kategori_id',$row->kategori_id)===(string)$k->id)>{{ $k->nama_kategori }}</option>@endforeach</select></div>
<div class="form-group"><label for="nama_produk">Nama produk</label><input class="form-control" id="nama_produk" name="nama_produk" value="{{ old('nama_produk',$row->nama_produk) }}" required></div>
<div class="form-group"><label for="detail">Detail produk</label><textarea class="form-control" id="detail" name="detail" rows="5">{{ old('detail',$row->detail) }}</textarea></div>
<div class="form-row">@foreach(['harga'=>['Harga (Rp)','0.01'],'stok'=>['Stok','1'],'berat'=>['Berat (kg)','0.001']] as $key=>[$label,$step])<div class="form-group col-md-4"><label for="{{ $key }}">{{ $label }}</label><input class="form-control" id="{{ $key }}" type="number" min="{{ $key==='berat'?'0.001':'0' }}" step="{{ $step }}" name="{{ $key }}" value="{{ old($key,$row->$key) }}" required></div>@endforeach</div>
<div class="form-group"><label for="status">Status penayangan</label><select class="form-control" id="status" name="status"><option value="1" @selected((string)old('status',$row->status??true)==='1')>Aktif</option><option value="0" @selected(!(bool)old('status',$row->status??true))>Nonaktif</option></select></div></div></div><hr><button class="btn btn-primary">Simpan</button> <a class="btn btn-secondary" href="{{ route('backend.produk.index') }}">Batal</a></form>
@endsection
@push('scripts')
<script src="{{ asset('assets/ckeditor.js') }}"></script><script>ClassicEditor.create(document.querySelector('#detail'),{toolbar:['heading','|','bold','italic','bulletedList','numberedList','|','undo','redo']}).catch(console.error);</script>
@endpush
