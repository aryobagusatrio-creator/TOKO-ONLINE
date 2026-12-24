<?php

namespace App\Http\Controllers;

use App\Models\{Pesanan, Notifikasi, LogAktivitas};

class PengirimanController extends Controller
{
    public function show(string $kode)
    {
        $pesanan = Pesanan::with(['produk.kategori', 'user', 'pengirimanLogs', 'review'])
            ->where('kode_pesanan', $kode)
            ->firstOrFail();

        $isPetugas = in_array((string) auth()->user()->role, ['0', '1'], true);
        abort_unless($isPetugas || $pesanan->user_id === auth()->id(), 403);

        // Pastikan log pengiriman minimal sudah tersinkron dengan tahap aktif saat ini
        if ($pesanan->pengirimanLogs->isEmpty()) {
            $pesanan->catatTahapPengiriman($pesanan->tahap_aktif);
            $pesanan->load('pengirimanLogs');
        }

        $logsByTahap = $pesanan->pengirimanLogs->keyBy('tahap');
        $currentTahap = $pesanan->tahap_aktif;
        $timeline = [];

        // Susun 10 tahapan (terbaru di atas agar status terbaru paling menonjol ala Shopee)
        for ($step = 10; $step >= 1; $step--) {
            $meta = Pesanan::TAHAP_PENGIRIMAN[$step];
            $log = $logsByTahap->get($step);

            if ($currentTahap === 10) {
                $state = 'done';
            } elseif ($step < $currentTahap) {
                $state = 'done';
            } elseif ($step === $currentTahap) {
                $state = 'active';
            } else {
                $state = 'pending';
            }

            $lokasiDefault = $pesanan->lokasiTahapDefault($step);
            $ketDefault = $pesanan->keteranganTahapDefault($step);

            $lokasi = ($log && $log->lokasi && $log->lokasi !== $meta['lokasi'])
                ? $log->lokasi
                : $lokasiDefault;

            $keterangan = ($log && $log->keterangan && $log->keterangan !== $meta['keterangan'])
                ? $log->keterangan
                : $ketDefault;

            $timeline[] = [
                'tahap' => $step,
                'nama' => $log?->aktivitas ?? $meta['nama'],
                'waktu' => $log?->waktu,
                'lokasi' => $lokasi,
                'keterangan' => $keterangan,
                'state' => $state,
                'is_latest' => $step === $currentTahap,
            ];
        }

        return view('frontend.pengiriman', [
            'pesanan' => $pesanan,
            'timeline' => $timeline,
            'currentTahap' => $currentTahap,
            'isPetugas' => $isPetugas,
        ]);
    }

    public function terima(string $kode)
    {
        $pesanan = Pesanan::with('produk')->where('kode_pesanan', $kode)->firstOrFail();
        abort_unless($pesanan->user_id === auth()->id() && (string) auth()->user()->role === '2', 403);

        if ($pesanan->status !== 'sudah_dibayar') {
            return back()->with('error', 'Pesanan belum dibayar.');
        }

        if ($pesanan->tahap_aktif < 10) {
            $lokasi = trim(implode(', ', array_filter([$pesanan->kecamatan, $pesanan->kota, $pesanan->provinsi]))) ?: 'Alamat Penerima';
            $pesanan->catatTahapPengiriman(
                10,
                $lokasi,
                'Pesanan telah dikonfirmasi diterima oleh pelanggan (' . auth()->user()->nama . ').'
            );

            Notifikasi::kirim(
                $pesanan->user_id,
                'Pesanan ' . $pesanan->kode_pesanan . ' Selesai',
                'Terima kasih! Paket "' . ($pesanan->produk?->nama_produk ?? 'Produk') . '" telah dikonfirmasi diterima. Yuk beri ulasan produk!',
                $pesanan->id
            );

            LogAktivitas::catat(
                'Pengiriman',
                'Pesanan Diterima',
                'Customer "' . auth()->user()->nama . '" mengonfirmasi pesanan ' . $pesanan->kode_pesanan . ' telah diterima.'
            );
        }

        return redirect()->route('pengiriman.show', $pesanan->kode_pesanan)
            ->with('success', 'Terima kasih! Pesanan telah dikonfirmasi diterima.');
    }
}
