<?php
namespace App\Http\Controllers;
use App\Models\{Kategori,LogAktivitas};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class KategoriController extends Controller {
    public function index() { return view('backend.v_kategori.index',['rows'=>Kategori::withCount('produk')->latest()->get()]); }
    public function create() { return view('backend.v_kategori.form',['row'=>new Kategori]); }
    public function edit(Kategori $kategori) { return view('backend.v_kategori.form',['row'=>$kategori]); }
    public function store(Request $request) {
        $kategori=Kategori::create($request->validate(['nama_kategori'=>'required|string|max:255|unique:kategori']));
        LogAktivitas::catat('Kategori','Tambah Kategori','Menambahkan kategori "'.$kategori->nama_kategori.'".');
        return redirect()->route('backend.kategori.index')->with('success','Kategori berhasil ditambahkan.');
    }
    public function update(Request $request,Kategori $kategori) {
        $namaLama=$kategori->nama_kategori;
        $kategori->update($request->validate(['nama_kategori'=>['required','string','max:255',Rule::unique('kategori')->ignore($kategori->id)]]));
        LogAktivitas::catat('Kategori','Ubah Kategori','Mengubah kategori "'.$namaLama.'" menjadi "'.$kategori->nama_kategori.'".');
        return redirect()->route('backend.kategori.index')->with('success','Kategori berhasil diperbarui.');
    }
    public function destroy(Kategori $kategori) {
        if ($kategori->produk()->exists()) return back()->with('error','Kategori masih memiliki produk.');
        $nama=$kategori->nama_kategori; $kategori->delete();
        LogAktivitas::catat('Kategori','Hapus Kategori','Menghapus kategori "'.$nama.'".');
        return back()->with('success','Kategori berhasil dihapus.');
    }
}
