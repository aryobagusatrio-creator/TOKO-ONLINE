@extends('backend.layout')
@section('title','Data Kategori')
@section('content')
<div class="page-head"><div><h1 class="page-title">Data Kategori</h1><span class="muted">Kelompokkan produk berdasarkan jenisnya.</span></div><a class="btn btn-primary" href="{{ route('backend.kategori.create') }}">+ Tambah Kategori</a></div>
<div class="panel"><div class="table-responsive"><table class="datatable"><thead><tr><th>No</th><th>Nama Kategori</th><th>Jumlah Produk</th><th class="no-sort">Aksi</th></tr></thead><tbody>@foreach($rows as $row)<tr><td>{{ $loop->iteration }}</td><td>{{ $row->nama_kategori }}</td><td>{{ $row->produk_count }}</td><td><div class="actions"><a class="btn btn-info btn-sm" href="{{ route('backend.kategori.edit',$row) }}">Ubah</a><form class="delete-form" method="POST" action="{{ route('backend.kategori.destroy',$row) }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></div></td></tr>@endforeach</tbody></table></div></div>
@endsection
