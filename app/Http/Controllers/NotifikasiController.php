<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;

class NotifikasiController extends Controller
{
    public function index()
    {
        abort_unless((string) auth()->user()->role === '2', 403, 'Halaman ini khusus untuk customer.');

        $rows = Notifikasi::with('pesanan')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('frontend.notifikasi', [
            'rows' => $rows,
            'unreadCount' => $rows->where('is_read', false)->count(),
        ]);
    }

    public function markRead(Notifikasi $notifikasi)
    {
        abort_unless((string) auth()->user()->role === '2' && $notifikasi->user_id === auth()->id(), 403);

        $notifikasi->update(['is_read' => true]);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead()
    {
        abort_unless((string) auth()->user()->role === '2', 403);

        Notifikasi::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }
}
