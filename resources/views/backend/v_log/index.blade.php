@extends('backend.layout')
@section('title', 'Log Aktivitas')
@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Log Aktivitas</h1>
        <span class="muted">Rekam jejak seluruh perubahan produk, stok, kategori, user, login, dan transaksi.</span>
    </div>
    <div class="actions">
        <a class="btn btn-sm {{ $modul === 'semua' ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('backend.log.index', ['modul' => 'semua']) }}">Semua</a>
        @foreach($moduls as $m)
            <a class="btn btn-sm {{ $modul === $m ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('backend.log.index', ['modul' => $m]) }}">{{ $m }}</a>
        @endforeach
    </div>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Modul</th>
                    <th>Aksi</th>
                    <th>Deskripsi</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td data-order="{{ $row->created_at->timestamp }}">{{ $row->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>
                            @if($row->user)
                                <strong>{{ $row->user->nama }}</strong><br>
                                <small class="muted">{{ $row->user->role_label }}</small>
                            @else
                                <span class="muted">Sistem / Terhapus</span>
                            @endif
                        </td>
                        <td><span class="badge badge-info">{{ $row->modul }}</span></td>
                        <td><strong>{{ $row->aksi }}</strong></td>
                        <td>{{ $row->deskripsi }}</td>
                        <td><small class="muted">{{ $row->ip_address ?: '-' }}</small></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
