<?php
namespace App\Http\Controllers;
use App\Models\{Produk,Kategori,FotoProduk};
use App\Helpers\ImageHelper;
use Illuminate\Http\Request;
class ProdukController extends Controller {
    public function index() { return view('backend.v_produk.index',['rows'=>Produk::with(['kategori','user'])->latest()->get()]); }
    public function create() { return view('backend.v_produk.form',['row'=>new Produk,'kategori'=>Kategori::orderBy('nama_kategori')->get()]); }
    public function edit(Produk $produk) { return view('backend.v_produk.form',['row'=>$produk,'kategori'=>Kategori::orderBy('nama_kategori')->get()]); }
    public function show(Produk $produk) { return view('backend.v_produk.show',['row'=>$produk->load(['kategori','user','fotos'])]); }
    private function data(Request $request, bool $new): array {
        $data=$request->validate(['kategori_id'=>'required|exists:kategori,id','nama_produk'=>'required|string|max:255','detail'=>'required|string|max:20000','harga'=>'required|numeric|min:0|max:999999999','stok'=>'required|integer|min:0|max:999999','berat'=>'required|numeric|min:0.001|max:99999','status'=>'required|boolean','foto'=>($new?'required':'nullable').'|image|mimes:jpeg,png,webp|max:4096|dimensions:max_width=5000,max_height=5000']);
        $data['detail']=\App\Helpers\DetailHelper::clean($data['detail']);
        if (trim(html_entity_decode(strip_tags($data['detail']),ENT_QUOTES,'UTF-8'))==='') throw \Illuminate\Validation\ValidationException::withMessages(['detail'=>'Detail produk wajib diisi.']);
        unset($data['foto']); if ($request->hasFile('foto')) $data['foto']=ImageHelper::upload($request->file('foto')); return $data;
    }
    public function store(Request $request) { Produk::create($this->data($request,true)+['user_id'=>auth()->id()]); return redirect()->route('backend.produk.index')->with('success','Produk berhasil ditambahkan.'); }
    public function update(Request $request,Produk $produk) { $old=$produk->foto; $data=$this->data($request,false); $produk->update($data); if(isset($data['foto'])) ImageHelper::delete($old); return redirect()->route('backend.produk.index')->with('success','Produk berhasil diperbarui.'); }
    public function destroy(Produk $produk) { $paths=$produk->fotos()->pluck('foto')->push($produk->foto); $produk->delete(); foreach($paths as $path) ImageHelper::delete($path); return back()->with('success','Produk berhasil dihapus.'); }
    public function storeFoto(Request $request,Produk $produk) { $request->validate(['foto'=>'required|image|mimes:jpeg,png,webp|max:4096|dimensions:max_width=5000,max_height=5000']); $produk->fotos()->create(['foto'=>ImageHelper::upload($request->file('foto'))]); return back()->with('success','Foto tambahan berhasil disimpan.'); }
    public function destroyFoto(Produk $produk,FotoProduk $foto) { abort_unless($foto->produk_id===$produk->id,404); $path=$foto->foto; $foto->delete(); ImageHelper::delete($path); return back()->with('success','Foto tambahan dihapus.'); }
}
