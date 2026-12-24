<?php
namespace App\Http\Controllers;
use App\Models\{User,Produk,Kategori,Pesanan};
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
    private function penjualanData(array $filters): array {
        $tanggalAwal=$filters['tanggal_awal'];
        $tanggalAkhir=$filters['tanggal_akhir'];
        $staffId=$filters['staff_id']??'';
        $kategoriId=$filters['kategori_id']??'';
        $produkId=$filters['produk_id']??'';
        $metode=$filters['metode_pembayaran']??'';

        $query=Pesanan::with(['produk.kategori','user','staff'])
            ->where('status','sudah_dibayar')
            ->where(function($q) use ($tanggalAwal,$tanggalAkhir){
                $q->where(function($sub) use ($tanggalAwal,$tanggalAkhir){
                    $sub->whereNotNull('paid_at')
                        ->whereDate('paid_at','>=',$tanggalAwal)
                        ->whereDate('paid_at','<=',$tanggalAkhir);
                })->orWhere(function($sub) use ($tanggalAwal,$tanggalAkhir){
                    $sub->whereNull('paid_at')
                        ->whereDate('created_at','>=',$tanggalAwal)
                        ->whereDate('created_at','<=',$tanggalAkhir);
                });
            });

        if ($staffId==='belum') {
            $query->whereNull('staff_id');
        } elseif ($staffId!=='') {
            $query->where('staff_id',(int)$staffId);
        }
        if ($kategoriId!=='') {
            $query->whereHas('produk',fn($q)=>$q->where('kategori_id',(int)$kategoriId));
        }
        if ($produkId!=='') {
            $query->where('produk_id',(int)$produkId);
        }
        if (in_array($metode,['qris','atm'],true)) {
            $query->where('metode_pembayaran',$metode);
        }

        $rows=$query->orderByRaw('COALESCE(paid_at, created_at) DESC')->get();
        $staffList=User::where('role','0')->orderBy('nama')->get();
        $kategoriList=Kategori::orderBy('nama_kategori')->get();
        $produkList=Produk::orderBy('nama_produk')->get();

        $filterLabels=[];
        if ($staffId==='belum') $filterLabels['Staff']='Belum dilayani';
        elseif ($staffId!=='') $filterLabels['Staff']=$staffList->firstWhere('id',(int)$staffId)?->nama ?? '-';
        if ($kategoriId!=='') $filterLabels['Kategori']=$kategoriList->firstWhere('id',(int)$kategoriId)?->nama_kategori ?? '-';
        if ($produkId!=='') $filterLabels['Produk']=$produkList->firstWhere('id',(int)$produkId)?->nama_produk ?? '-';
        if ($metode==='qris') $filterLabels['Metode']='QRIS';
        elseif ($metode==='atm') $filterLabels['Metode']='Transfer ATM';

        return [
            'rows'=>$rows,
            'data'=>[
                'tanggal_awal'=>$tanggalAwal,
                'tanggal_akhir'=>$tanggalAkhir,
                'staff_id'=>$staffId,
                'kategori_id'=>$kategoriId,
                'produk_id'=>$produkId,
                'metode_pembayaran'=>$metode,
            ],
            'staffList'=>$staffList,
            'kategoriList'=>$kategoriList,
            'produkList'=>$produkList,
            'filterLabels'=>$filterLabels,
            'totalPenjualan'=>(float)$rows->sum('total'),
            'totalHargaProduk'=>(float)$rows->sum('subtotal'),
            'totalQuantity'=>(int)$rows->sum('qty'),
            'jumlahTransaksi'=>$rows->count(),
        ];
    }
    public function formPenjualan(Request $request) {
        $filters=[
            'tanggal_awal'=>$request->query('tanggal_awal',now()->startOfMonth()->format('Y-m-d')),
            'tanggal_akhir'=>$request->query('tanggal_akhir',now()->format('Y-m-d')),
            'staff_id'=>(string)$request->query('staff_id',''),
            'kategori_id'=>(string)$request->query('kategori_id',''),
            'produk_id'=>(string)$request->query('produk_id',''),
            'metode_pembayaran'=>(string)$request->query('metode_pembayaran',''),
        ];
        if ($request->hasAny(['tanggal_awal','tanggal_akhir'])) {
            $validated=$request->validate([
                'tanggal_awal'=>'required|date',
                'tanggal_akhir'=>'required|date|after_or_equal:tanggal_awal',
                'staff_id'=>'nullable|string',
                'kategori_id'=>'nullable|integer|exists:kategori,id',
                'produk_id'=>'nullable|integer|exists:produk,id',
                'metode_pembayaran'=>'nullable|in:qris,atm',
            ]);
            $filters['tanggal_awal']=$validated['tanggal_awal'];
            $filters['tanggal_akhir']=$validated['tanggal_akhir'];
        }
        return view('backend.v_laporan.penjualan',$this->penjualanData($filters));
    }
    public function cetakPenjualan(Request $request) {
        $validated=$request->validate([
            'tanggal_awal'=>'required|date',
            'tanggal_akhir'=>'required|date|after_or_equal:tanggal_awal',
            'staff_id'=>'nullable|string',
            'kategori_id'=>'nullable|integer|exists:kategori,id',
            'produk_id'=>'nullable|integer|exists:produk,id',
            'metode_pembayaran'=>'nullable|in:qris,atm',
        ]);
        return view('backend.v_laporan.cetak_penjualan',$this->penjualanData($validated));
    }
}
