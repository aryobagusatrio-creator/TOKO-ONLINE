<?php

namespace App\Http\Controllers;

use App\Models\{Pesanan, LogAktivitas};
use App\Services\PesananNotifikasiService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $tahap = $request->query('tahap', 'aktif');
        $query = Pesanan::with(['produk', 'user', 'staff'])
            ->whereIn('status', ['sudah_dibayar', 'dibatalkan'])
            ->latest('paid_at')
            ->latest();

        if ($tahap === 'aktif') {
            $query->where('status', 'sudah_dibayar')->where('status_pengiriman', '!=', 'diterima');
        } elseif ($tahap === 'selesai') {
            $query->where('status', 'sudah_dibayar')->where('status_pengiriman', 'diterima');
        } elseif ($tahap === 'dibatalkan') {
            $query->where('status', 'dibatalkan');
        }

        return view('backend.v_pemesanan.index', [
            'rows' => $query->get(),
            'tahap' => $tahap,
            'statusPengirimanList' => Pesanan::STATUS_PENGIRIMAN,
            'tahapPengirimanList' => Pesanan::TAHAP_PENGIRIMAN,
            'totalAktif' => Pesanan::where('status', 'sudah_dibayar')->where('status_pengiriman', '!=', 'diterima')->count(),
            'totalDikemas' => Pesanan::where('status', 'sudah_dibayar')->where('status_pengiriman', 'dikemas')->count(),
            'totalSelesai' => Pesanan::where('status', 'sudah_dibayar')->where('status_pengiriman', 'diterima')->count(),
            'totalBatal' => Pesanan::where('status', 'dibatalkan')->count(),
        ]);
    }

    public function updatePengiriman(Request $request, Pesanan $pesanan, PesananNotifikasiService $notifService)
    {
        $statusLama = $pesanan->status;
        $tahapLama = $pesanan->tahap_aktif;
        $labelLama = $statusLama === 'dibatalkan' ? 'Pesanan Dibatalkan' : $pesanan->tahap_aktif_nama;

        // Tangani pembatalan pesanan
        if ($request->input('tahap_pengiriman') === 'dibatalkan') {
            if ($statusLama === 'dibatalkan') {
                return back()->with('success', 'Status pesanan ' . $pesanan->kode_pesanan . ' tidak berubah (notifikasi tidak dikirim ulang).');
            }

            $pesanan->update(['status' => 'dibatalkan']);
            $terkirim = $notifService->kirimPerubahanStatus($pesanan, 'dibatalkan');

            LogAktivitas::catat(
                'Pemesanan',
                'Batalkan Pesanan',
                'Pesanan ' . $pesanan->kode_pesanan . ' diubah menjadi Dibatalkan' . ($terkirim ? ' (notifikasi otomatis terkirim).' : ' (gagal mengirim notifikasi).')
            );

            $infoNotif = $terkirim
                ? 'Notifikasi otomatis telah dikirim ke pelanggan.'
                : 'Status tersimpan, namun pengiriman notifikasi mengalami kendala (tercatat di log).';

            return back()->with('success', 'Pesanan ' . $pesanan->kode_pesanan . ' dibatalkan. ' . $infoNotif);
        }

        if ($request->filled('tahap_pengiriman')) {
            $data = $request->validate([
                'tahap_pengiriman' => 'required|integer|min:1|max:10',
                'lokasi' => 'nullable|string|max:150',
                'keterangan' => 'nullable|string|max:500',
            ]);
            $tahapBaru = (int) $data['tahap_pengiriman'];
            $lokasi = $data['lokasi'] ?? null;
            $keterangan = $data['keterangan'] ?? null;
        } else {
            $data = $request->validate([
                'status_pengiriman' => ['required', Rule::in(array_keys(Pesanan::STATUS_PENGIRIMAN))],
            ]);
            $tahapBaru = Pesanan::tahapDariStatusRingkas($data['status_pengiriman']);
            $lokasi = null;
            $keterangan = null;
        }

        // Jangan kirim notifikasi jika status benar-benar tidak berubah
        if ($statusLama !== 'dibatalkan' && $tahapBaru === $tahapLama && !$lokasi && !$keterangan) {
            return back()->with('success', 'Status pesanan ' . $pesanan->kode_pesanan . ' tidak berubah (notifikasi tidak dikirim ulang).');
        }

        if ((string) auth()->user()->role === '0' && $pesanan->staff_id === null) {
            $pesanan->update(['staff_id' => auth()->id()]);
        }
        if ($statusLama === 'dibatalkan') {
            $pesanan->update(['status' => 'sudah_dibayar']);
        }

        $pesanan->catatTahapPengiriman($tahapBaru, $lokasi, $keterangan);
        $labelBaru = Pesanan::TAHAP_PENGIRIMAN[$tahapBaru]['nama'];

        $terkirim = $notifService->kirimPerubahanStatus($pesanan, $tahapBaru);

        LogAktivitas::catat(
            'Pengiriman',
            'Update Status Pengiriman',
            'Status pengiriman pesanan ' . $pesanan->kode_pesanan . ' diubah dari "' . $labelLama . '" menjadi "' . $labelBaru . '"' . ($terkirim ? ' dan notifikasi otomatis terkirim ke pelanggan.' : ' (pengiriman notifikasi gagal, tercatat di log).')
        );

        $infoNotif = $terkirim
            ? 'Notifikasi otomatis berhasil dikirim ke pelanggan.'
            : 'Status tersimpan, namun pengiriman notifikasi mengalami kendala (tercatat di log).';

        return back()->with('success', 'Status ' . $pesanan->kode_pesanan . ' diperbarui menjadi "' . $labelBaru . '". ' . $infoNotif);
    }
}
