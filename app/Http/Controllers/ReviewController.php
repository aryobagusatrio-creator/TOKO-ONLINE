<?php

namespace App\Http\Controllers;

use App\Helpers\ImageHelper;
use App\Models\{Produk, Pesanan, ReviewProduk, LogAktivitas};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ReviewController extends Controller
{
    public function store(Request $request, Produk $produk)
    {
        abort_unless((string) auth()->user()->role === '2', 403, 'Hanya customer yang dapat memberikan ulasan produk.');
        abort_unless($produk->status, 404);

        $eligibleQuery = Pesanan::where('user_id', auth()->id())
            ->where('produk_id', $produk->id)
            ->where('status', 'sudah_dibayar')
            ->where(function ($q) {
                $q->where('status_pengiriman', 'diterima')
                  ->orWhere('tahap_pengiriman', 10);
            });

        if ($request->filled('pesanan_id')) {
            $order = (clone $eligibleQuery)->whereKey((int) $request->input('pesanan_id'))->first();
            abort_unless($order !== null, 403, 'Ulasan hanya dapat diberikan untuk pesanan yang sudah Anda beli dan terima.');
            $alreadyReviewed = ReviewProduk::where('pesanan_id', $order->id)
                ->where('produk_id', $produk->id)
                ->exists();
            abort_if($alreadyReviewed, 403, 'Anda sudah memberikan ulasan untuk item produk pada transaksi ini.');
        } else {
            $reviewedOrderIds = ReviewProduk::where('user_id', auth()->id())
                ->where('produk_id', $produk->id)
                ->whereNotNull('pesanan_id')
                ->pluck('pesanan_id');

            $order = (clone $eligibleQuery)
                ->when($reviewedOrderIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $reviewedOrderIds))
                ->oldest()
                ->first();

            abort_unless($order !== null, 403, 'Ulasan hanya dapat diberikan oleh pembeli yang sudah menerima produk ini dan belum mengulas transaksi tersebut.');
        }

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'nullable|string|max:1000',
            'foto' => 'nullable|image|mimes:jpeg,png,webp|max:4096|dimensions:max_width=5000,max_height=5000',
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm|max:20480',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = ImageHelper::upload($request->file('foto'));
        }

        $videoPath = null;
        if ($request->hasFile('video')) {
            $videoFile = $request->file('video');
            $dir = public_path('uploads/reviews/videos');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $ext = $videoFile->getClientOriginalExtension() ?: 'mp4';
            $name = 'rev_' . now()->format('YmdHis') . '_' . Str::random(10) . '.' . strtolower($ext);
            $videoFile->move($dir, $name);
            $videoPath = 'uploads/reviews/videos/' . $name;
        }

        ReviewProduk::create([
            'produk_id' => $produk->id,
            'user_id' => auth()->id(),
            'pesanan_id' => $order->id,
            'item_pesanan_id' => $order->id,
            'rating' => (int) $data['rating'],
            'ulasan' => trim((string) ($data['ulasan'] ?? '')),
            'foto' => $fotoPath,
            'video' => $videoPath,
            'verified_purchase' => true,
        ]);

        LogAktivitas::catat(
            'Review',
            'Tambah Ulasan',
            'Customer "' . auth()->user()->nama . '" memberi rating ' . $data['rating'] . '/5 untuk produk "' . $produk->nama_produk . '" (Pesanan ' . $order->kode_pesanan . ').'
        );

        return redirect()->to(route('katalog.show', $produk) . '#ulasan')
            ->with('success', 'Terima kasih! Penilaian dan ulasan Anda berhasil dikirim.');
    }

    public function backendIndex()
    {
        return view('backend.v_review.index', [
            'rows' => ReviewProduk::with(['produk', 'user', 'pesanan'])->latest()->get(),
        ]);
    }

    public function destroy(ReviewProduk $review)
    {
        $produkNama = $review->produk?->nama_produk ?? '-';
        $foto = $review->foto;
        $video = $review->video;
        $review->delete();

        ImageHelper::delete($foto);
        if ($video && File::exists(public_path($video))) {
            File::delete(public_path($video));
        }

        LogAktivitas::catat(
            'Review',
            'Hapus Ulasan',
            'Menghapus ulasan pada produk "' . $produkNama . '".'
        );

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
