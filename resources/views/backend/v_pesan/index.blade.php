@extends('backend.layout')
@section('title', 'Pesan Customer per Produk')
@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Pesan Customer</h1>
        <span class="muted">Ruang percakapan (termasuk lampiran foto &amp; video) untuk setiap pelanggan dan produk.</span>
    </div>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Customer</th>
                    <th>Pesan Terakhir</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th class="no-sort">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rooms as $room)
                    @php($last = $room->latestMessage)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center" style="gap:10px">
                                @if($room->produk?->foto)
                                    <img class="thumb" src="{{ asset($room->produk->foto) }}" alt="" style="width:44px;height:44px">
                                @endif
                                <div>
                                    <strong>{{ $room->produk?->nama_produk ?? 'Produk #' . $room->produk_id }}</strong><br>
                                    <small class="muted">ID #{{ $room->produk_id }} · Rp {{ number_format($room->produk?->harga ?? 0, 0, ',', '.') }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <strong>{{ $room->user?->nama ?? '-' }}</strong><br>
                            <small class="muted">{{ $room->user?->email ?? '' }}</small>
                        </td>
                        <td>
                            @if($last)
                                <small class="muted">{{ $last->pengirim === 'admin' ? 'Admin:' : 'Customer:' }}</small>
                                {{ \Illuminate\Support\Str::limit($last->isi, 65) }}
                                @if($last->foto || $last->video)
                                    <div class="mt-1">
                                        @if($last->foto)<span class="badge badge-light border">Foto</span>@endif
                                        @if($last->video)<span class="badge badge-light border">Video</span>@endif
                                    </div>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $last ? $last->created_at->format('d/m/Y H:i') : $room->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($room->unread_count > 0)
                                <span class="badge badge-danger">{{ $room->unread_count }} baru</span>
                            @else
                                <span class="badge badge-secondary">Terbaca</span>
                            @endif
                        </td>
                        <td>
                            <a class="btn btn-primary btn-sm" href="{{ route('backend.pesan.show', $room) }}">Buka Chat</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
