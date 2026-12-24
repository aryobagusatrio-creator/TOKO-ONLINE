<?php

namespace App\Http\Controllers;

use App\Models\{Wishlist, Produk};

class WishlistController extends Controller
{
    public function index()
    {
        abort_unless((string) auth()->user()->role === '2', 403, 'Halaman wishlist khusus untuk customer.');

        $wishIds = Wishlist::where('user_id', auth()->id())->latest()->pluck('produk_id')->all();
        $rows = Produk::with('kategori')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->where('status', true)
            ->whereIn('id', $wishIds)
            ->get()
            ->sortBy(fn ($p) => array_search($p->id, $wishIds, true))
            ->values();

        return view('frontend.wishlist', [
            'rows' => $rows,
            'wishlistIds' => $wishIds,
        ]);
    }

    public function toggle(Produk $produk)
    {
        abort_unless((string) auth()->user()->role === '2', 403, 'Hanya customer yang dapat menggunakan wishlist.');
        abort_unless($produk->status, 404);

        $existing = Wishlist::where('user_id', auth()->id())->where('produk_id', $produk->id)->first();
        if ($existing) {
            $existing->delete();
            return back()->with('success', '"' . $produk->nama_produk . '" dihapus dari wishlist.');
        }

        Wishlist::create([
            'user_id' => auth()->id(),
            'produk_id' => $produk->id,
        ]);

        return back()->with('success', '"' . $produk->nama_produk . '" disimpan ke wishlist.');
    }
}
