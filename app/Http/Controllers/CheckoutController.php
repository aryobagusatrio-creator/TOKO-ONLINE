<?php

namespace App\Http\Controllers;

use App\Models\{Pesanan, Produk, User, LogAktivitas};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    private function ensureCustomer(Request $request)
    {
        if (!auth()->check()) {
            if ($request->isMethod('GET')) {
                $request->session()->put('url.intended', $request->fullUrl());
            }
            return redirect()->route('login')
                ->with('warning', 'Silakan login ke akun user terlebih dahulu untuk melakukan pembayaran.');
        }
        if ((string) auth()->user()->role !== '2') {
            $produkParam = $request->route('produk');
            $target = $produkParam ? route('katalog.show', $produkParam) : route('katalog');
            return redirect()->to($target)
                ->with('error', 'Silakan login menggunakan akun user (customer) untuk melakukan pembayaran.');
        }
        return null;
    }

    public function create(Request $request, Produk $produk)
    {
        if ($redirect = $this->ensureCustomer($request)) {
            return $redirect;
        }
        abort_unless($produk->status, 404);
        $produk->load('kategori');
        $qty = max(1, (int) $request->query('qty', 1));
        if ($produk->stok > 0) {
            $qty = min($qty, $produk->stok);
        }

        return view('frontend.checkout', [
            'produk' => $produk,
            'qty' => $qty,
            'biayaProteksi' => Pesanan::BIAYA_PROTEKSI,
            'opsiPengiriman' => Pesanan::OPSI_PENGIRIMAN,
            'bankAtm' => array_keys(Pesanan::BANK_ATM),
            'user' => auth()->user(),
        ]);
    }

    public function store(Request $request, Produk $produk)
    {
        if ($redirect = $this->ensureCustomer($request)) {
            return $redirect;
        }
        abort_unless($produk->status, 404);

        $data = $request->validate([
            'nama_penerima' => 'required|string|max:255',
            'no_telp' => 'required|regex:/^[0-9]{10,13}$/',
            'alamat' => 'required|string|max:1000',
            'kecamatan' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
            'qty' => 'required|integer|min:1',
            'proteksi_kerusakan' => 'nullable|boolean',
            'opsi_pengiriman' => ['required', Rule::in(array_keys(Pesanan::OPSI_PENGIRIMAN))],
            'metode_pembayaran' => ['required', Rule::in(['atm', 'qris'])],
            'bank' => [
                'nullable',
                Rule::requiredIf(fn () => $request->input('metode_pembayaran') === 'atm'),
                Rule::in(array_keys(Pesanan::BANK_ATM)),
            ],
        ]);

        $pesanan = DB::transaction(function () use ($produk, $data, $request) {
            $lockedProduk = Produk::whereKey($produk->id)->lockForUpdate()->firstOrFail();
            if (!$lockedProduk->status) {
                abort(404);
            }
            if ($lockedProduk->stok < $data['qty']) {
                throw ValidationException::withMessages([
                    'qty' => 'Stok tidak mencukupi. Tersisa ' . $lockedProduk->stok . ' unit.',
                ]);
            }

            $proteksi = $request->boolean('proteksi_kerusakan');
            $biayaProteksi = $proteksi ? Pesanan::BIAYA_PROTEKSI : 0;
            $shipInfo = Pesanan::OPSI_PENGIRIMAN[$data['opsi_pengiriman']];
            $biayaPengiriman = $shipInfo['biaya'];
            $subtotal = $lockedProduk->harga * $data['qty'];
            $total = $subtotal + $biayaProteksi + $biayaPengiriman;

            $lockedProduk->decrement('stok', $data['qty']);
            $staffOnline = User::staffOnline();

            $pesanan = Pesanan::create([
                'kode_pesanan' => 'INV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(8)),
                'user_id' => auth()->id(),
                'staff_id' => $staffOnline?->id,
                'produk_id' => $lockedProduk->id,
                'nama_penerima' => $data['nama_penerima'],
                'no_telp' => $data['no_telp'],
                'alamat' => $data['alamat'],
                'kecamatan' => $data['kecamatan'] ?? null,
                'kota' => $data['kota'] ?? null,
                'provinsi' => $data['provinsi'] ?? null,
                'kode_pos' => $data['kode_pos'] ?? null,
                'qty' => $data['qty'],
                'harga_satuan' => $lockedProduk->harga,
                'subtotal' => $subtotal,
                'proteksi_kerusakan' => $proteksi,
                'biaya_proteksi' => $biayaProteksi,
                'opsi_pengiriman' => $data['opsi_pengiriman'],
                'ekspedisi' => Pesanan::defaultEkspedisi($data['opsi_pengiriman']),
                'nomor_resi' => Pesanan::generateNomorResi($data['opsi_pengiriman']),
                'biaya_pengiriman' => $biayaPengiriman,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'bank' => $data['metode_pembayaran'] === 'atm' ? $data['bank'] : null,
                'total' => $total,
                'status' => 'menunggu_pembayaran',
                'status_pengiriman' => 'dikemas',
                'tahap_pengiriman' => 1,
                'estimasi_tiba' => now()->addDays($shipInfo['hari'] ?? 3)->toDateString(),
            ]);

            $pesanan->catatTahapPengiriman(1);

            LogAktivitas::catat(
                'Transaksi',
                'Buat Pesanan',
                'Pesanan ' . $pesanan->kode_pesanan . ' untuk "' . $lockedProduk->nama_produk . '" (' . $data['qty'] . ' unit, total Rp ' . number_format($total, 0, ',', '.') . ').'
            );

            return $pesanan;
        });

        return redirect()->route('checkout.show', $pesanan->kode_pesanan)
            ->with('success', 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran.');
    }

    public function show(string $kode)
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('warning', 'Silakan login ke akun user terlebih dahulu untuk melihat detail pembayaran.');
        }

        $pesanan = Pesanan::with('produk.kategori')->where('kode_pesanan', $kode)->firstOrFail();
        $isPetugas = in_array((string) auth()->user()->role, ['0', '1'], true);
        abort_unless($isPetugas || $pesanan->user_id === auth()->id(), 403);

        return view('frontend.payment', [
            'pesanan' => $pesanan,
        ]);
    }

    public function confirm(string $kode)
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('warning', 'Silakan login ke akun user terlebih dahulu untuk mengonfirmasi pembayaran.');
        }

        $pesanan = DB::transaction(function () use ($kode) {
            $order = Pesanan::where('kode_pesanan', $kode)->lockForUpdate()->firstOrFail();
            abort_unless($order->user_id === auth()->id(), 403);

            if ($order->status !== 'sudah_dibayar') {
                $updates = [
                    'status' => 'sudah_dibayar',
                    'paid_at' => now(),
                ];
                if ($order->staff_id === null) {
                    $staffOnline = User::staffOnline();
                    if ($staffOnline) {
                        $updates['staff_id'] = $staffOnline->id;
                    }
                }
                $order->update($updates);
                $order->catatTahapPengiriman(max(2, $order->tahap_aktif));
                LogAktivitas::catat(
                    'Transaksi',
                    'Pembayaran Lunas',
                    'Pesanan ' . $order->kode_pesanan . ' telah dikonfirmasi dibayar via ' . $order->metode_label . ' (Rp ' . number_format($order->total, 0, ',', '.') . ').'
                );
            }

            return $order;
        });

        return redirect()->route('checkout.show', $pesanan->kode_pesanan)
            ->with('success', 'Pembayaran berhasil dikonfirmasi! Transaksi telah masuk ke riwayat transaksi petugas.');
    }
}
