<?php

namespace App\Http\Controllers;

use App\Helpers\ImageHelper;
use App\Models\{Pesanan, Wishlist, Keranjang};
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index()
    {
        abort_unless((string) auth()->user()->role === '2', 403, 'Halaman profil khusus untuk customer.');

        $user = auth()->user();
        $recentOrders = Pesanan::with('produk')->where('user_id', $user->id)->latest()->take(5)->get();

        return view('frontend.profil', [
            'user' => $user,
            'totalPesanan' => Pesanan::where('user_id', $user->id)->count(),
            'pesananSelesai' => Pesanan::where('user_id', $user->id)->where('status', 'sudah_dibayar')->where(fn ($q) => $q->where('status_pengiriman', 'diterima')->orWhere('tahap_pengiriman', 10))->count(),
            'totalWishlist' => Wishlist::where('user_id', $user->id)->count(),
            'totalKeranjang' => (int) Keranjang::where('user_id', $user->id)->sum('qty'),
            'recentOrders' => $recentOrders,
        ]);
    }

    public function update(Request $request)
    {
        abort_unless((string) auth()->user()->role === '2', 403);

        $user = auth()->user();
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'hp' => 'required|regex:/^[0-9]{10,13}$/',
            'alamat' => 'nullable|string|max:500',
            'password' => 'nullable|string|min:8|confirmed',
            'foto' => 'nullable|image|mimes:jpeg,png,webp|max:4096|dimensions:max_width=5000,max_height=5000',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $oldFoto = $user->foto;
        unset($data['foto']);
        if ($request->hasFile('foto')) {
            $data['foto'] = ImageHelper::upload($request->file('foto'));
        }

        $user->update($data);
        if (isset($data['foto']) && $oldFoto) {
            ImageHelper::delete($oldFoto);
        }

        return redirect()->route('customer.profil.index')->with('success', 'Profil akun berhasil diperbarui.');
    }
}
