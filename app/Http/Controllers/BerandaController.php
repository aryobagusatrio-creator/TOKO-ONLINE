<?php

namespace App\Http\Controllers;

use App\Models\{User, Kategori, Produk, Pesanan, LogAktivitas, ReviewProduk, Pesan};

class BerandaController extends Controller
{
    public function index()
    {
        $stokPerKategori = Kategori::withCount('produk')
            ->withSum('produk as total_stok', 'stok')
            ->orderBy('nama_kategori')
            ->get();

        // Grafik penjualan 7 hari terakhir (data asli dari database)
        $chartDays = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateStr = $date->toDateString();
            $sum = (float) Pesanan::where('status', 'sudah_dibayar')
                ->where(function ($q) use ($dateStr) {
                    $q->whereDate('paid_at', $dateStr)
                      ->orWhere(function ($sub) use ($dateStr) {
                          $sub->whereNull('paid_at')->whereDate('created_at', $dateStr);
                      });
                })
                ->sum('total');
            $chartDays[] = [
                'label' => $date->format('d M'),
                'total' => $sum,
            ];
        }
        $maxChart = max(1, (float) collect($chartDays)->max('total'));

        return view('backend.v_beranda.index', [
            'users' => User::count(),
            'customers' => User::where('role', '2')->count(),
            'petugas' => User::whereIn('role', ['0', '1'])->count(),
            'kategori' => Kategori::count(),
            'produk' => Produk::count(),
            'produkAktif' => Produk::where('status', true)->count(),
            'stok' => Produk::sum('stok'),
            'stokMenipisCount' => Produk::where('stok', '<=', 5)->count(),
            'stokMenipis' => Produk::with('kategori')->where('stok', '<=', 5)->orderBy('stok')->take(8)->get(),
            'stokPerKategori' => $stokPerKategori,
            'transaksiDibayar' => Pesanan::where('status', 'sudah_dibayar')->count(),
            'transaksiMenunggu' => Pesanan::where('status', 'menunggu_pembayaran')->count(),
            'pesananAktif' => Pesanan::where('status', 'sudah_dibayar')->where('status_pengiriman', '!=', 'diterima')->count(),
            'pendapatan' => Pesanan::where('status', 'sudah_dibayar')->sum('total'),
            'totalUlasan' => ReviewProduk::count(),
            'pesanBaru' => Pesan::where('pengirim', 'pengguna')->where('is_read', false)->count(),
            'chartDays' => $chartDays,
            'maxChart' => $maxChart,
            'latest' => Produk::with('kategori')->latest()->take(5)->get(),
            'latestUsers' => User::latest()->take(5)->get(),
            'latestTransaksi' => Pesanan::with('produk')->where('status', 'sudah_dibayar')->latest('paid_at')->take(5)->get(),
            'latestLogs' => LogAktivitas::with('user')->latest()->take(8)->get(),
        ]);
    }
}
