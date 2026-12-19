<?php
namespace App\Http\Controllers;
use App\Models\{User,Kategori,Produk};
class BerandaController extends Controller {
    public function index() {
        return view('backend.v_beranda.index',['users'=>User::count(),'kategori'=>Kategori::count(),'produk'=>Produk::count(),'stok'=>Produk::sum('stok'),'latest'=>Produk::with('kategori')->latest()->take(5)->get()]);
    }
}
