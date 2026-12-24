@extends('backend.layout')
@section('title', 'Ulasan Produk')
@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Ulasan &amp; Rating Produk</h1>
        <span class="muted">Daftar ulasan pembeli terverifikasi beserta rating bintang, foto, dan video.</span>
    </div>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Pesanan</th>
                    <th>Customer</th>
                    <th>Rating</th>
                    <th>Ulasan</th>
                    <th>Media</th>
                    <th>Tanggal</th>
                    <th class="no-sort">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $row->produk?->nama_produk ?? '-' }}</strong></td>
                        <td>
                            <strong>{{ $row->pesanan?->kode_pesanan ?? '-' }}</strong><br>
                            @if($row->verified_purchase && $row->pesanan_id)
                                <span class="badge badge-success">Pembelian Terverifikasi</span>
                            @endif
                        </td>
                        <td>{{ $row->user?->nama ?? '-' }}</td>
                        <td data-order="{{ $row->rating }}">
                            <span style="color:#f59e0b">{!! str_repeat('★', $row->rating) . str_repeat('☆', 5 - $row->rating) !!}</span>
                            <small class="muted">({{ $row->rating }}/5)</small>
                        </td>
                        <td>{{ $row->ulasan ?: '—' }}</td>
                        <td>
                            @if($row->foto)
                                <a href="{{ asset($row->foto) }}" target="_blank" rel="noopener">
                                    <img class="thumb" src="{{ asset($row->foto) }}" alt="Foto ulasan">
                                </a>
                            @endif
                            @if($row->video)
                                <div class="mt-1"><a href="{{ asset($row->video) }}" target="_blank" rel="noopener" class="small">Lihat Video</a></div>
                            @endif
                            @if(!$row->foto && !$row->video)
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <form class="delete-form" method="POST" action="{{ route('backend.review.destroy', $row) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
