<?php
namespace App\Http\Controllers;
use App\Models\{Produk,Kategori,FotoProduk,Pesanan,LogAktivitas,User};
use App\Helpers\ImageHelper;
use Illuminate\Http\Request;
class ProdukController extends Controller {
    public function index(Request $request) {
        $filters=[
            'kategori_id'=>(string)$request->query('kategori_id',''),
            'status'=>(string)$request->query('status',''),
            'stok'=>(string)$request->query('stok',''),
            'user_id'=>(string)$request->query('user_id',''),
        ];
        $query=Produk::with(['kategori','user']);
        if ($filters['kategori_id']!=='') $query->where('kategori_id',(int)$filters['kategori_id']);
        if (in_array($filters['status'],['0','1'],true)) $query->where('status',$filters['status']==='1');
        if ($filters['stok']==='habis') $query->where('stok',0);
        elseif ($filters['stok']==='menipis') $query->whereBetween('stok',[1,5]);
        elseif ($filters['stok']==='tersedia') $query->where('stok','>',5);
        if ((string)auth()->user()->role==='1' && $filters['user_id']!=='') $query->where('user_id',(int)$filters['user_id']);
        return view('backend.v_produk.index',[
            'rows'=>$query->latest()->get(),
            'filters'=>$filters,
            'kategoriList'=>Kategori::orderBy('nama_kategori')->get(),
            'pengelolaList'=>User::whereIn('role',['0','1'])->orderBy('nama')->get(),
        ]);
    }
    public function create() { return view('backend.v_produk.form',['row'=>new Produk,'kategori'=>Kategori::orderBy('nama_kategori')->get()]); }
    public function edit(Produk $produk) { return view('backend.v_produk.form',['row'=>$produk,'kategori'=>Kategori::orderBy('nama_kategori')->get()]); }
    public function show(Produk $produk) { return view('backend.v_produk.show',['row'=>$produk->load(['kategori','user','fotos'])]); }
    private function data(Request $request, bool $new): array {
        $data=$request->validate(['kategori_id'=>'required|exists:kategori,id','nama_produk'=>'required|string|max:255','detail'=>'required|string|max:20000','harga'=>'required|numeric|min:0|max:999999999','stok'=>'required|integer|min:0|max:999999','berat'=>'required|numeric|min:0.001|max:99999','status'=>'required|boolean','foto'=>($new?'required':'nullable').'|image|mimes:jpeg,png,webp|max:4096|dimensions:max_width=5000,max_height=5000']);
        $data['detail']=\App\Helpers\DetailHelper::clean($data['detail']);
        if (trim(html_entity_decode(strip_tags($data['detail']),ENT_QUOTES,'UTF-8'))==='') throw \Illuminate\Validation\ValidationException::withMessages(['detail'=>'Detail produk wajib diisi.']);
        unset($data['foto']); if ($request->hasFile('foto')) $data['foto']=ImageHelper::upload($request->file('foto')); return $data;
    }
    public function store(Request $request) {
        $produk=Produk::create($this->data($request,true)+['user_id'=>auth()->id()]);
        LogAktivitas::catat('Produk','Tambah Produk','Menambahkan produk "'.$produk->nama_produk.'" (stok awal: '.$produk->stok.', harga: Rp '.number_format($produk->harga,0,',','.').').');
        return redirect()->route('backend.produk.index')->with('success','Produk berhasil ditambahkan.');
    }
    public function update(Request $request,Produk $produk) {
        $old=$produk->foto; $oldStok=$produk->stok; $data=$this->data($request,false); $produk->update($data);
        if(isset($data['foto'])) ImageHelper::delete($old);
        $note=$oldStok!==$produk->stok ? ' (stok: '.$oldStok.' → '.$produk->stok.')' : '';
        LogAktivitas::catat('Produk','Ubah Produk','Memperbarui produk "'.$produk->nama_produk.'"'.$note.'.');
        return redirect()->route('backend.produk.index')->with('success','Produk berhasil diperbarui.');
    }
    public function destroy(Produk $produk) {
        if (Pesanan::where('produk_id',$produk->id)->exists()) {
            return back()->with('error','Produk tidak dapat dihapus karena sudah memiliki riwayat pesanan. Nonaktifkan status produk jika ingin menyembunyikannya dari katalog.');
        }
        $nama=$produk->nama_produk; $paths=$produk->fotos()->pluck('foto')->push($produk->foto); $produk->delete();
        foreach($paths as $path) ImageHelper::delete($path);
        LogAktivitas::catat('Produk','Hapus Produk','Menghapus produk "'.$nama.'".');
        return back()->with('success','Produk berhasil dihapus.');
    }
    public function storeFoto(Request $request,Produk $produk) {
        $request->validate(['foto'=>'required|image|mimes:jpeg,png,webp|max:4096|dimensions:max_width=5000,max_height=5000']);
        $produk->fotos()->create(['foto'=>ImageHelper::upload($request->file('foto'))]);
        LogAktivitas::catat('Produk','Tambah Foto','Menambahkan foto tambahan untuk produk "'.$produk->nama_produk.'".');
        return back()->with('success','Foto tambahan berhasil disimpan.');
    }
    public function destroyFoto(Produk $produk,FotoProduk $foto) {
        abort_unless($foto->produk_id===$produk->id,404); $path=$foto->foto; $foto->delete(); ImageHelper::delete($path);
        LogAktivitas::catat('Produk','Hapus Foto','Menghapus foto tambahan dari produk "'.$produk->nama_produk.'".');
        return back()->with('success','Foto tambahan dihapus.');
    }
}
