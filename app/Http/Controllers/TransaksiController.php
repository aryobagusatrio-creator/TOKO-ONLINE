<?php

namespace App\Http\Controllers;

use App\Models\{Pesanan, LogAktivitas};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'sudah_dibayar');
        $query = Pesanan::with(['produk', 'user', 'staff'])->latest('paid_at')->latest();

        if ($status === 'sudah_dibayar') {
            $query->where('status', 'sudah_dibayar');
        } elseif ($status === 'menunggu_pembayaran') {
            $query->where('status', 'menunggu_pembayaran');
        }

        return view('backend.v_transaksi.index', [
            'rows' => $query->get(),
            'status' => $status,
            'statusPengirimanList' => Pesanan::STATUS_PENGIRIMAN,
            'totalDibayar' => Pesanan::where('status', 'sudah_dibayar')->count(),
            'totalPendapatan' => Pesanan::where('status', 'sudah_dibayar')->sum('total'),
            'totalMenunggu' => Pesanan::where('status', 'menunggu_pembayaran')->count(),
        ]);
    }

    public function updatePengiriman(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status_pengiriman' => ['required', Rule::in(array_keys(Pesanan::STATUS_PENGIRIMAN))],
        ]);

        $lama = $pesanan->status_pengiriman_label;
        $pesanan->update(['status_pengiriman' => $data['status_pengiriman']]);
        $baru = Pesanan::STATUS_PENGIRIMAN[$data['status_pengiriman']];

        LogAktivitas::catat(
            'Pengiriman',
            'Update Status Pengiriman',
            'Status pengiriman pesanan ' . $pesanan->kode_pesanan . ' diubah dari "' . $lama . '" menjadi "' . $baru . '".'
        );

        return back()->with('success', 'Status pengiriman ' . $pesanan->kode_pesanan . ' diperbarui menjadi "' . $baru . '".');
    }
}
