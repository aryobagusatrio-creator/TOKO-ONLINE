@extends('backend.layout')
@section('title','Laporan '.ucfirst($jenis))
@section('content')
<div class="page-head"><div><h1 class="page-title">Laporan Data {{ ucfirst($jenis) }}</h1><p class="muted mb-0">Pilih periode berdasarkan tanggal pembuatan data.</p></div></div>
<form class="panel" method="GET" action="{{ route('backend.laporan.cetak'.$jenis) }}"><div class="form-group"><label for="tanggal_awal">Tanggal awal</label><input class="form-control" id="tanggal_awal" type="date" name="tanggal_awal" value="{{ old('tanggal_awal',now()->startOfMonth()->format('Y-m-d')) }}" required></div><div class="form-group"><label for="tanggal_akhir">Tanggal akhir</label><input class="form-control" id="tanggal_akhir" type="date" name="tanggal_akhir" value="{{ old('tanggal_akhir',now()->format('Y-m-d')) }}" required></div><button class="btn btn-primary mt-2">Cetak Laporan</button></form>
@endsection
