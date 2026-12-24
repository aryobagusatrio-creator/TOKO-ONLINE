<?php

namespace App\Services;

use App\Models\{Pesanan, Notifikasi};
use Illuminate\Support\Facades\Log;

class PesananNotifikasiService
{
    /**
     * Kirim notifikasi otomatis saat status pesanan/pengiriman berubah.
     * Arsitektur ini terpusat sehingga kanal tambahan (Email/WhatsApp) dapat ditambahkan di sini.
     */
    public function kirimPerubahanStatus(Pesanan $pesanan, int|string $tahapAtauStatus): bool
    {
        if (!$pesanan->user_id) {
            return false;
        }

        $pesanan->loadMissing('produk');
        $waktu = now()->format('d M Y, H:i') . ' WIB';
        $produkNama = $pesanan->produk?->nama_produk ?? 'Produk';
        $ekspedisi = $pesanan->ekspedisi_label;
        $resi = $pesanan->nomor_resi_display;

        if ($tahapAtauStatus === 'dibatalkan') {
            $judul = 'Pesanan Dibatalkan';
            $statusLabel = 'Pesanan Dibatalkan';
            $keterangan = 'Pesanan #' . $pesanan->kode_pesanan . ' (' . $produkNama . ') telah dibatalkan oleh admin.';
        } else {
            $tahap = max(1, min(10, (int) $tahapAtauStatus));
            $meta = Pesanan::TAHAP_PENGIRIMAN[$tahap];
            $statusLabel = $meta['nama'];
            $judul = match ($tahap) {
                1 => 'Pesanan Berhasil Dibuat!',
                2 => 'Pesanan Sedang Diproses!',
                3 => 'Pesanan Sedang Dikemas!',
                4 => 'Paket Menunggu Penjemputan Kurir!',
                5 => 'Paket Diserahkan ke Kurir!',
                6 => 'Paket Tiba di Pusat Sortir!',
                7 => 'Pesanan Sedang Dikirim!',
                8 => 'Paket Tiba di Kota Tujuan!',
                9 => 'Paket Sedang Diantar Kurir!',
                10 => 'Paket Berhasil Diterima!',
                default => 'Update Status Pesanan',
            };
            $keterangan = $pesanan->keteranganTahapDefault($tahap);
            $lokasiTahap = $pesanan->lokasiTahapDefault($tahap);
        }

        $baris = [
            'Pesanan #' . $pesanan->kode_pesanan . ' (' . $produkNama . ') — ' . $statusLabel . '.',
            $keterangan,
            '',
            'Ekspedisi: ' . $ekspedisi,
            'Nomor Resi: ' . $resi,
        ];
        if (isset($lokasiTahap)) {
            $baris[] = 'Lokasi: ' . $lokasiTahap;
        }
        $baris[] = 'Waktu Update: ' . $waktu;
        $baris[] = '';
        $baris[] = $tahapAtauStatus === 'dibatalkan'
            ? 'Jika ada pertanyaan, silakan hubungi admin melalui halaman Tanya Admin.'
            : 'Silakan pantau perjalanan paket melalui halaman Informasi Pengiriman.';

        try {
            Notifikasi::kirim(
                $pesanan->user_id,
                $judul,
                implode("\n", $baris),
                $pesanan->id
            );

            return true;
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim notifikasi perubahan status pesanan.', [
                'pesanan_id' => $pesanan->id,
                'kode_pesanan' => $pesanan->kode_pesanan,
                'user_id' => $pesanan->user_id,
                'tahap' => $tahapAtauStatus,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
