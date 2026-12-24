<?php

namespace App\Http\Controllers;

use App\Models\{Produk, Kategori, Pesanan, ReviewProduk, Wishlist};
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    private function customerWishlistIds(): array
    {
        if (!auth()->check() || (string) auth()->user()->role !== '2') {
            return [];
        }
        return Wishlist::where('user_id', auth()->id())->pluck('produk_id')->all();
    }

    private function applyCatalogFilters($query, Request $request)
    {
        if ($request->filled('q')) {
            $query->where('nama_produk', 'like', '%' . $request->string('q') . '%');
        }
        if ($request->filled('kategori')) {
            $query->where('kategori_id', (int) $request->input('kategori'));
        }
        if ($request->filled('min_harga') && is_numeric($request->input('min_harga'))) {
            $query->where('harga', '>=', (float) $request->input('min_harga'));
        }
        if ($request->filled('max_harga') && is_numeric($request->input('max_harga'))) {
            $query->where('harga', '<=', (float) $request->input('max_harga'));
        }

        return match ($request->input('sort', 'terbaru')) {
            'harga_asc' => $query->orderBy('harga', 'asc'),
            'harga_desc' => $query->orderBy('harga', 'desc'),
            'rating' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count'),
            default => $query->latest(),
        };
    }

    public function index(Request $request)
    {
        $base = Produk::with('kategori')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->where('status', true);

        $rows = $this->applyCatalogFilters(clone $base, $request)
            ->paginate(12)
            ->withQueryString();

        $isFiltering = $request->hasAny(['q', 'kategori', 'min_harga', 'max_harga', 'sort']);
        $unggulan = (clone $base)->orderByDesc('reviews_avg_rating')->orderByDesc('stok')->take(4)->get();
        $terbaru = (clone $base)->latest()->take(4)->get();

        $terlarisIds = Pesanan::selectRaw('produk_id, SUM(qty) as terjual')
            ->where('status', 'sudah_dibayar')
            ->groupBy('produk_id')
            ->orderByDesc('terjual')
            ->limit(4)
            ->pluck('produk_id')
            ->all();

        $terlaris = !empty($terlarisIds)
            ? (clone $base)->whereIn('id', $terlarisIds)->get()->sortBy(fn ($p) => array_search($p->id, $terlarisIds, true))->values()
            : (clone $base)->orderByDesc('stok')->take(4)->get();

        return view('frontend.index', [
            'rows' => $rows,
            'isFiltering' => $isFiltering,
            'kategori' => Kategori::withCount(['produk' => fn ($q) => $q->where('status', true)])->orderBy('nama_kategori')->get(),
            'unggulan' => $unggulan,
            'terbaru' => $terbaru,
            'terlaris' => $terlaris,
            'heroProduk' => $unggulan->first() ?? $terbaru->first(),
            'wishlistIds' => $this->customerWishlistIds(),
        ]);
    }

    public function produk(Request $request)
    {
        $query = Produk::with('kategori')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->where('status', true);

        $rows = $this->applyCatalogFilters($query, $request)
            ->paginate(12)
            ->withQueryString();

        return view('frontend.produk', [
            'rows' => $rows,
            'kategori' => Kategori::withCount(['produk' => fn ($q) => $q->where('status', true)])->orderBy('nama_kategori')->get(),
            'wishlistIds' => $this->customerWishlistIds(),
        ]);
    }

    public function show(Request $request, Produk $produk)
    {
        abort_unless($produk->status, 404);

        $produk->load(['kategori', 'fotos', 'reviews.user', 'reviews.pesanan']);
        $allReviews = $produk->reviews;
        $totalUlasan = $allReviews->count();
        $avgRating = $totalUlasan > 0 ? round((float) $allReviews->avg('rating'), 1) : 0.0;

        $distribusi = [];
        for ($bintang = 5; $bintang >= 1; $bintang--) {
            $jumlah = $allReviews->where('rating', $bintang)->count();
            $distribusi[$bintang] = [
                'jumlah' => $jumlah,
                'persen' => $totalUlasan > 0 ? (int) round(($jumlah / $totalUlasan) * 100) : 0,
            ];
        }

        $filterBintang = $request->query('bintang');
        $filterMedia = $request->boolean('media');
        $filteredReviews = $allReviews;
        if ($filterBintang && in_array((int) $filterBintang, [1, 2, 3, 4, 5], true)) {
            $filteredReviews = $filteredReviews->where('rating', (int) $filterBintang);
        }
        if ($filterMedia) {
            $filteredReviews = $filteredReviews->filter(fn ($r) => filled($r->foto) || filled($r->video));
        }

        $eligibleOrders = collect();
        $isWished = false;
        if (auth()->check() && (string) auth()->user()->role === '2') {
            $isWished = Wishlist::where('user_id', auth()->id())->where('produk_id', $produk->id)->exists();

            $reviewedOrderIds = ReviewProduk::where('user_id', auth()->id())
                ->where('produk_id', $produk->id)
                ->whereNotNull('pesanan_id')
                ->pluck('pesanan_id');

            $eligibleOrders = Pesanan::where('user_id', auth()->id())
                ->where('produk_id', $produk->id)
                ->where('status', 'sudah_dibayar')
                ->where(function ($q) {
                    $q->where('status_pengiriman', 'diterima')
                      ->orWhere('tahap_pengiriman', 10);
                })
                ->when($reviewedOrderIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $reviewedOrderIds))
                ->latest('paid_at')
                ->get();
        }

        return view('frontend.show', [
            'row' => $produk,
            'reviews' => $filteredReviews,
            'filterBintang' => $filterBintang,
            'filterMedia' => $filterMedia,
            'totalUlasan' => $totalUlasan,
            'avgRating' => $avgRating,
            'distribusi' => $distribusi,
            'eligibleOrders' => $eligibleOrders,
            'canReview' => $eligibleOrders->isNotEmpty(),
            'isWished' => $isWished,
        ]);
    }
}
