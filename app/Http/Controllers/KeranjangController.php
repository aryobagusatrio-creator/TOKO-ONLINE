<?php

namespace App\Http\Controllers;

use App\Models\{Keranjang, Produk};
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        abort_unless((string) auth()->user()->role === '2', 403, 'Halaman keranjang khusus untuk customer.');

        $items = Keranjang::with('produk.kategori')
            ->where('user_id', auth()->id())
            ->latest()
            ->get()
            ->filter(fn ($i) => $i->produk && $i->produk->status)
            ->values();

        return view('frontend.keranjang', [
            'items' => $items,
        ]);
    }

    public function store(Request $request, Produk $produk)
    {
        abort_unless((string) auth()->user()->role === '2', 403, 'Hanya customer yang dapat menambah ke keranjang.');
        abort_unless($produk->status, 404);

        if ($produk->stok < 1) {
            return back()->with('error', 'Maaf, stok produk sedang habis.');
        }

        $qty = max(1, (int) $request->input('qty', 1));
        $item = Keranjang::where('user_id', auth()->id())->where('produk_id', $produk->id)->first();

        if ($item) {
            $newQty = min($produk->stok, $item->qty + $qty);
            $item->update(['qty' => $newQty]);
        } else {
            Keranjang::create([
                'user_id' => auth()->id(),
                'produk_id' => $produk->id,
                'qty' => min($produk->stok, $qty),
            ]);
        }

        return back()->with('success', '"' . $produk->nama_produk . '" ditambahkan ke keranjang.');
    }

    public function update(Request $request, Keranjang $keranjang)
    {
        abort_unless((string) auth()->user()->role === '2' && $keranjang->user_id === auth()->id(), 403);

        $max = max(1, (int) ($keranjang->produk?->stok ?? 1));
        $data = $request->validate([
            'qty' => 'required|integer|min:1|max:' . $max,
        ]);

        $keranjang->update(['qty' => $data['qty']]);

        return back()->with('success', 'Jumlah produk diperbarui.');
    }

    public function destroy(Keranjang $keranjang)
    {
        abort_unless((string) auth()->user()->role === '2' && $keranjang->user_id === auth()->id(), 403);

        $keranjang->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
