<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class CustomerPesananController extends Controller
{
    public function index(Request $request)
    {
        abort_unless((string) auth()->user()->role === '2', 403, 'Halaman ini khusus untuk customer.');

        $tab = $request->query('tab', 'semua');
        $all = Pesanan::with(['produk', 'review'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $counts = [
            'semua' => $all->count(),
            'belum_dibayar' => $all->where('status', 'menunggu_pembayaran')->count(),
            'dikemas' => $all->filter(fn ($p) => $p->status === 'sudah_dibayar' && ($p->status_pengiriman ?: 'dikemas') === 'dikemas')->count(),
            'dikirim' => $all->filter(fn ($p) => $p->status === 'sudah_dibayar' && in_array($p->status_pengiriman, ['dikirim_kurir', 'transit_dc'], true))->count(),
            'selesai' => $all->filter(fn ($p) => $p->sudah_diterima)->count(),
            'dibatalkan' => $all->where('status', 'dibatalkan')->count(),
        ];

        $rows = match ($tab) {
            'belum_dibayar' => $all->where('status', 'menunggu_pembayaran')->values(),
            'dikemas' => $all->filter(fn ($p) => $p->status === 'sudah_dibayar' && ($p->status_pengiriman ?: 'dikemas') === 'dikemas')->values(),
            'dikirim' => $all->filter(fn ($p) => $p->status === 'sudah_dibayar' && in_array($p->status_pengiriman, ['dikirim_kurir', 'transit_dc'], true))->values(),
            'selesai' => $all->filter(fn ($p) => $p->sudah_diterima)->values(),
            'dibatalkan' => $all->where('status', 'dibatalkan')->values(),
            default => $all,
        };

        return view('frontend.pesanan', [
            'rows' => $rows,
            'tab' => $tab,
            'counts' => $counts,
            'steps' => Pesanan::STATUS_PENGIRIMAN,
        ]);
    }
}
