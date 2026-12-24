<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pesanan extends Model
{
    public const BIAYA_PROTEKSI = 15000;

    public const OPSI_PENGIRIMAN = [
        'instant' => ['label' => 'Instant', 'estimasi' => '1–3 jam', 'biaya' => 35000, 'hari' => 0, 'ekspedisi' => 'GoSend Instant'],
        'sameday' => ['label' => 'Same Day', 'estimasi' => 'Tiba hari ini', 'biaya' => 20000, 'hari' => 0, 'ekspedisi' => 'SPX Sameday'],
        'reguler' => ['label' => 'Reguler', 'estimasi' => '2–4 hari kerja', 'biaya' => 10000, 'hari' => 3, 'ekspedisi' => 'SPX Express'],
    ];

    public const BANK_ATM = [
        'BCA' => '8801 0812 3456 7890',
        'BNI' => '9881 0812 3456 7890',
        'BRI' => '2621 0812 3456 7890',
        'Mandiri' => '7001 0812 3456 7890',
    ];

    public const STATUS_PENGIRIMAN = [
        'dikemas' => 'Masih Dikemas',
        'dikirim_kurir' => 'Sudah Dikirim ke Kurir',
        'transit_dc' => 'Transit di DC',
        'diterima' => 'Sudah Diterima Customer',
    ];

    public const TAHAP_PENGIRIMAN = [
        1 => [
            'nama' => 'Pesanan berhasil dibuat',
            'lokasi' => 'Sistem TokoOnline',
            'keterangan' => 'Pesanan telah tercatat di sistem dan menunggu proses penjual.',
            'status_ringkas' => 'dikemas',
        ],
        2 => [
            'nama' => 'Penjual sedang memproses pesanan',
            'lokasi' => 'TokoOnline Official Store',
            'keterangan' => 'Penjual telah mengonfirmasi pesanan dan menyiapkan barang.',
            'status_ringkas' => 'dikemas',
        ],
        3 => [
            'nama' => 'Pesanan sedang dikemas',
            'lokasi' => 'Gudang TokoOnline',
            'keterangan' => 'Barang sedang dikemas dengan aman sebelum diserahkan ke kurir.',
            'status_ringkas' => 'dikemas',
        ],
        4 => [
            'nama' => 'Paket menunggu penjemputan kurir',
            'lokasi' => 'Gudang TokoOnline',
            'keterangan' => 'Paket sudah selesai dikemas dan menunggu kurir ekspedisi melakukan penjemputan.',
            'status_ringkas' => 'dikemas',
        ],
        5 => [
            'nama' => 'Paket telah diserahkan kepada kurir',
            'lokasi' => 'Drop Point Ekspedisi',
            'keterangan' => 'Paket berhasil di-pickup dan telah diserahkan kepada kurir ekspedisi.',
            'status_ringkas' => 'dikirim_kurir',
        ],
        6 => [
            'nama' => 'Paket tiba di pusat sortir',
            'lokasi' => 'Pusat Sortir Utama (DC)',
            'keterangan' => 'Paket telah tiba di pusat sortir (Distribution Center) untuk proses pemilahan rute.',
            'status_ringkas' => 'transit_dc',
        ],
        7 => [
            'nama' => 'Paket sedang dalam perjalanan ke kota tujuan',
            'lokasi' => 'Transit Antar Kota',
            'keterangan' => 'Paket telah diberangkatkan dari pusat sortir menuju kota tujuan penerima.',
            'status_ringkas' => 'transit_dc',
        ],
        8 => [
            'nama' => 'Paket tiba di kota tujuan',
            'lokasi' => 'Hub Kota Tujuan',
            'keterangan' => 'Paket telah tiba di gudang cabang kota tujuan dan siap dikirim ke alamat penerima.',
            'status_ringkas' => 'transit_dc',
        ],
        9 => [
            'nama' => 'Paket sedang diantar oleh kurir',
            'lokasi' => 'Kurir Pengantar Area Penerima',
            'keterangan' => 'Kurir sedang dalam perjalanan mengantarkan paket menuju alamat penerima.',
            'status_ringkas' => 'transit_dc',
        ],
        10 => [
            'nama' => 'Paket berhasil diterima',
            'lokasi' => 'Alamat Penerima',
            'keterangan' => 'Paket telah diterima oleh penerima di alamat tujuan. Terima kasih telah berbelanja!',
            'status_ringkas' => 'diterima',
        ],
    ];

    protected $table = 'pesanan';

    protected $fillable = [
        'kode_pesanan',
        'user_id',
        'staff_id',
        'produk_id',
        'nama_penerima',
        'no_telp',
        'alamat',
        'kecamatan',
        'kota',
        'provinsi',
        'kode_pos',
        'qty',
        'harga_satuan',
        'subtotal',
        'proteksi_kerusakan',
        'biaya_proteksi',
        'opsi_pengiriman',
        'ekspedisi',
        'nomor_resi',
        'biaya_pengiriman',
        'metode_pembayaran',
        'bank',
        'total',
        'status',
        'status_pengiriman',
        'tahap_pengiriman',
        'paid_at',
        'tanggal_dikirim',
        'estimasi_tiba',
    ];

    protected $casts = [
        'qty' => 'integer',
        'harga_satuan' => 'float',
        'subtotal' => 'float',
        'proteksi_kerusakan' => 'boolean',
        'biaya_proteksi' => 'float',
        'biaya_pengiriman' => 'float',
        'total' => 'float',
        'tahap_pengiriman' => 'integer',
        'paid_at' => 'datetime',
        'tanggal_dikirim' => 'datetime',
        'estimasi_tiba' => 'date',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function pengirimanLogs()
    {
        return $this->hasMany(PengirimanLog::class)->orderByDesc('tahap');
    }

    public function review()
    {
        return $this->hasOne(ReviewProduk::class, 'pesanan_id');
    }

    public function getSudahDiterimaAttribute(): bool
    {
        return $this->status === 'sudah_dibayar'
            && ($this->status_pengiriman === 'diterima' || $this->tahap_pengiriman === 10);
    }

    public static function defaultEkspedisi(string $opsi): string
    {
        return self::OPSI_PENGIRIMAN[$opsi]['ekspedisi'] ?? 'SPX Express';
    }

    public static function generateNomorResi(string $opsi = 'reguler'): string
    {
        $prefix = match ($opsi) {
            'instant' => 'GSID',
            'sameday' => 'SPXSD',
            default => 'SPXID',
        };
        return $prefix . now()->format('Ymd') . Str::upper(Str::random(8));
    }

    public static function tahapDariStatusRingkas(string $statusRingkas): int
    {
        return match ($statusRingkas) {
            'dikirim_kurir' => 5,
            'transit_dc' => 6,
            'diterima' => 10,
            default => 3,
        };
    }

    public function getLokasiDcAttribute(): string
    {
        $kota = trim((string) $this->kota);
        $provinsi = trim((string) $this->provinsi);
        $kecamatan = trim((string) $this->kecamatan);
        $alamat = trim((string) $this->alamat);

        if ($kota && $provinsi) {
            return 'DC ' . $kota . ', ' . $provinsi;
        }
        if ($kota) {
            return 'DC ' . $kota;
        }
        if ($provinsi) {
            return 'DC ' . $provinsi;
        }
        if ($kecamatan) {
            return 'DC ' . $kecamatan;
        }
        if ($alamat) {
            return 'DC Area ' . Str::limit($alamat, 40);
        }

        return 'Pusat Sortir Utama (DC)';
    }

    public function lokasiTahapDefault(int $step): string
    {
        $stepInfo = self::TAHAP_PENGIRIMAN[$step] ?? null;
        $default = $stepInfo['lokasi'] ?? 'Sistem TokoOnline';

        $kecamatan = trim((string) $this->kecamatan);
        $kota = trim((string) $this->kota);
        $provinsi = trim((string) $this->provinsi);
        $alamat = trim((string) $this->alamat);
        $lokasiDc = $this->lokasi_dc;
        $wilayahLengkap = trim(implode(', ', array_filter([$kecamatan, $kota, $provinsi])));

        return match ($step) {
            6 => $lokasiDc,
            7 => $kota
                ? 'Transit dari ' . $lokasiDc . ' menuju ' . ($kecamatan ? $kecamatan . ', ' . $kota : $kota)
                : ($provinsi ? 'Transit dari ' . $lokasiDc . ' menuju ' . $provinsi : $default),
            8 => ($kecamatan && $kota)
                ? 'Hub DC ' . $kecamatan . ', ' . $kota
                : ($kota ? 'Hub DC ' . $kota : ($provinsi ? 'Hub DC ' . $provinsi : $default)),
            9 => ($kecamatan && $kota)
                ? 'Kurir Area ' . $kecamatan . ', ' . $kota
                : ($kota ? 'Kurir Area ' . $kota : ($kecamatan ? 'Kurir Area ' . $kecamatan : $default)),
            10 => $wilayahLengkap ?: ($alamat ?: $default),
            default => $default,
        };
    }

    public function keteranganTahapDefault(int $step): string
    {
        $stepInfo = self::TAHAP_PENGIRIMAN[$step] ?? null;
        $default = $stepInfo['keterangan'] ?? '';

        $kecamatan = trim((string) $this->kecamatan);
        $kota = trim((string) $this->kota);
        $provinsi = trim((string) $this->provinsi);
        $lokasiDc = $this->lokasi_dc;
        $tujuan = trim(implode(', ', array_filter([$kecamatan, $kota, $provinsi])));

        if ($step === 6 && $lokasiDc !== 'Pusat Sortir Utama (DC)') {
            return 'Paket telah tiba di ' . $lokasiDc . ' (Distribution Center) untuk proses pemilahan rute menuju alamat tujuan.';
        }
        if ($step === 7 && $tujuan) {
            return 'Paket telah diberangkatkan dari ' . $lokasiDc . ' menuju ' . $tujuan . '.';
        }
        if ($step === 8 && $tujuan) {
            return 'Paket telah tiba di gudang cabang ' . $tujuan . ' dan siap dikirim ke alamat penerima.';
        }
        if ($step === 9 && $tujuan) {
            return 'Kurir sedang dalam perjalanan mengantarkan paket menuju alamat penerima di ' . $tujuan . '.';
        }

        return $default;
    }

    public function catatTahapPengiriman(int $tahap, ?string $lokasi = null, ?string $keterangan = null): void
    {
        $tahap = max(1, min(10, $tahap));
        $info = self::TAHAP_PENGIRIMAN[$tahap];

        $updates = [
            'tahap_pengiriman' => $tahap,
            'status_pengiriman' => $info['status_ringkas'],
        ];

        if (!$this->ekspedisi) {
            $updates['ekspedisi'] = self::defaultEkspedisi($this->opsi_pengiriman ?: 'reguler');
        }
        if (!$this->nomor_resi) {
            $updates['nomor_resi'] = self::generateNomorResi($this->opsi_pengiriman ?: 'reguler');
        }
        if (!$this->estimasi_tiba) {
            $hari = self::OPSI_PENGIRIMAN[$this->opsi_pengiriman]['hari'] ?? 3;
            $updates['estimasi_tiba'] = ($this->created_at ?? now())->copy()->addDays($hari)->toDateString();
        }
        if ($tahap >= 5 && !$this->tanggal_dikirim) {
            $updates['tanggal_dikirim'] = now();
        }

        $this->update($updates);

        $existing = $this->pengirimanLogs()->pluck('tahap')->all();
        for ($step = 1; $step <= $tahap; $step++) {
            $stepInfo = self::TAHAP_PENGIRIMAN[$step];
            $stepLokasi = ($step === $tahap && $lokasi) ? $lokasi : $this->lokasiTahapDefault($step);
            $stepKet = ($step === $tahap && $keterangan) ? $keterangan : $this->keteranganTahapDefault($step);

            if (!in_array($step, $existing, true)) {
                PengirimanLog::create([
                    'pesanan_id' => $this->id,
                    'tahap' => $step,
                    'aktivitas' => $stepInfo['nama'],
                    'lokasi' => $stepLokasi,
                    'keterangan' => $stepKet,
                    'waktu' => $step === 1 ? ($this->created_at ?? now()) : now(),
                ]);
            } elseif ($step === $tahap && ($lokasi || $keterangan)) {
                PengirimanLog::where('pesanan_id', $this->id)
                    ->where('tahap', $step)
                    ->update([
                        'lokasi' => $stepLokasi,
                        'keterangan' => $stepKet,
                        'waktu' => now(),
                    ]);
            }
        }
    }

    public function getPengirimanLabelAttribute(): string
    {
        $info = self::OPSI_PENGIRIMAN[$this->opsi_pengiriman] ?? null;
        return $info ? $info['label'] . ' (' . $info['estimasi'] . ')' : $this->opsi_pengiriman;
    }

    public function getLayananLabelAttribute(): string
    {
        return self::OPSI_PENGIRIMAN[$this->opsi_pengiriman]['label'] ?? ucfirst((string) $this->opsi_pengiriman);
    }

    public function getEstimasiWaktuLabelAttribute(): string
    {
        return self::OPSI_PENGIRIMAN[$this->opsi_pengiriman]['estimasi'] ?? '2–4 hari kerja';
    }

    public function getEkspedisiLabelAttribute(): string
    {
        return $this->ekspedisi ?: self::defaultEkspedisi($this->opsi_pengiriman ?: 'reguler');
    }

    public function getNomorResiDisplayAttribute(): string
    {
        if ($this->nomor_resi) {
            return $this->nomor_resi;
        }
        return 'SPXID' . ($this->created_at ? $this->created_at->format('Ymd') : now()->format('Ymd')) . str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    public function getEstimasiTibaDisplayAttribute(): string
    {
        $date = $this->estimasi_tiba
            ?: ($this->created_at ?? now())->copy()->addDays(self::OPSI_PENGIRIMAN[$this->opsi_pengiriman]['hari'] ?? 3);
        return $date->translatedFormat('d M Y');
    }

    public function getMetodeLabelAttribute(): string
    {
        if ($this->metode_pembayaran === 'atm') {
            return 'Transfer ATM' . ($this->bank ? ' - ' . $this->bank : '');
        }
        return 'QRIS';
    }

    public function getNomorVaAttribute(): ?string
    {
        if ($this->metode_pembayaran !== 'atm' || !$this->bank) {
            return null;
        }
        return self::BANK_ATM[$this->bank] ?? null;
    }

    public function getStatusPengirimanLabelAttribute(): string
    {
        $key = $this->status_pengiriman ?: 'dikemas';
        return self::STATUS_PENGIRIMAN[$key] ?? 'Masih Dikemas';
    }

    public function getStatusPengirimanStepAttribute(): int
    {
        return match ($this->status_pengiriman ?: 'dikemas') {
            'dikirim_kurir' => 2,
            'transit_dc' => 3,
            'diterima' => 4,
            default => 1,
        };
    }

    public function getTahapAktifAttribute(): int
    {
        if ($this->tahap_pengiriman >= 1 && $this->tahap_pengiriman <= 10) {
            return $this->tahap_pengiriman;
        }
        return self::tahapDariStatusRingkas($this->status_pengiriman ?: 'dikemas');
    }

    public function getTahapAktifNamaAttribute(): string
    {
        return self::TAHAP_PENGIRIMAN[$this->tahap_aktif]['nama'] ?? 'Pesanan berhasil dibuat';
    }
}
