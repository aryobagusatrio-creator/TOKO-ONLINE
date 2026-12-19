<?php
namespace App\Http\Controllers;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class KategoriController extends Controller {
    public function index() { return view('backend.v_kategori.index',['rows'=>Kategori::withCount('produk')->latest()->get()]); }
    public function create() { return view('backend.v_kategori.form',['row'=>new Kategori]); }
    public function edit(Kategori $kategori) { return view('backend.v_kategori.form',['row'=>$kategori]); }
    public function store(Request $request) { Kategori::create($request->validate(['nama_kategori'=>'required|string|max:255|unique:kategori'])); return redirect()->route('backend.kategori.index')->with('success','Kategori berhasil ditambahkan.'); }
    public function update(Request $request,Kategori $kategori) { $kategori->update($request->validate(['nama_kategori'=>['required','string','max:255',Rule::unique('kategori')->ignore($kategori->id)]])); return redirect()->route('backend.kategori.index')->with('success','Kategori berhasil diperbarui.'); }
    public function destroy(Kategori $kategori) {
        if ($kategori->produk()->exists()) return back()->with('error','Kategori masih memiliki produk.');
        $kategori->delete(); return back()->with('success','Kategori berhasil dihapus.');
    }
}
