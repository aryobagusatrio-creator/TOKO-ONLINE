<?php
namespace App\Http\Controllers;
use App\Models\{User,Produk};
use Illuminate\Http\Request;
class LaporanController extends Controller {
    public function formUser() { return view('backend.v_laporan.form',['jenis'=>'user']); }
    public function formProduk() { return view('backend.v_laporan.form',['jenis'=>'produk']); }
    private function cetak(Request $request,string $jenis) {
        $data=$request->validate(['tanggal_awal'=>'required|date','tanggal_akhir'=>'required|date|after_or_equal:tanggal_awal']);
        $query=$jenis==='user'?User::query():Produk::with('kategori');
        $rows=$query->whereDate('created_at','>=',$data['tanggal_awal'])->whereDate('created_at','<=',$data['tanggal_akhir'])->get();
        return view('backend.v_laporan.cetak',compact('jenis','rows','data'));
    }
    public function cetakUser(Request $request) { return $this->cetak($request,'user'); }
    public function cetakProduk(Request $request) { return $this->cetak($request,'produk'); }
}
