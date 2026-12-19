<?php
namespace App\Http\Controllers;
use App\Models\{Produk,Kategori};
use Illuminate\Http\Request;
class KatalogController extends Controller {
    public function index(Request $request) {
        $query=Produk::with('kategori')->where('status',true);
        if ($request->filled('q')) $query->where('nama_produk','like','%'.$request->string('q').'%');
        if ($request->filled('kategori')) $query->where('kategori_id',$request->input('kategori'));
        return view('frontend.index',['rows'=>$query->latest()->paginate(12)->withQueryString(),'kategori'=>Kategori::orderBy('nama_kategori')->get()]);
    }
    public function show(Produk $produk) { abort_unless($produk->status,404); return view('frontend.show',['row'=>$produk->load(['kategori','fotos'])]); }
}
