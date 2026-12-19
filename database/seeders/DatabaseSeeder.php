<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{User,Kategori,Produk};
class DatabaseSeeder extends Seeder {
    public function run(): void {
        if (User::query()->exists()) return; // Seed only a fresh database.
        $admin=User::firstOrCreate(['email'=>'admin@gmail.com'],['nama'=>'Administrator','role'=>'1','status'=>true,'password'=>'P@55word','hp'=>'081234567890']);
        User::firstOrCreate(['email'=>'staff@gmail.com'],['nama'=>'Staff Toko','role'=>'0','status'=>true,'password'=>'P@55word','hp'=>'081234567891']);
        $items=[
            ['Audio','Studio Headphone','Headphone over-ear dengan bantalan lembut untuk menikmati musik dan bekerja.',349000,24,0.45,'headphone'],
            ['Aksesori Komputer','Mechanical Keyboard','Keyboard mekanikal untuk ruang kerja, nyaman digunakan setiap hari.',499000,15,0.9,'keyboard'],
            ['Aksesori Komputer','Wireless Mouse','Mouse nirkabel dengan desain ergonomis dan koneksi praktis.',159000,32,0.15,'mouse'],
            ['Audio','Portable Speaker','Speaker ringkas dengan suara jernih untuk menemani kegiatan harian.',299000,18,0.65,'speaker'],
            ['Gadget','Digital Camera','Kamera untuk mendokumentasikan momen dan perjalanan.',2999000,8,0.7,'camera'],
            ['Gadget','Classic Watch','Jam tangan minimalis dengan desain elegan untuk berbagai kegiatan.',249000,20,0.2,'watch'],
        ];
        foreach($items as [$category,$name,$detail,$price,$stock,$weight,$image]) {
            $k=Kategori::firstOrCreate(['nama_kategori'=>$category]);
            Produk::firstOrCreate(['nama_produk'=>$name],['kategori_id'=>$k->id,'user_id'=>$admin->id,'status'=>true,'detail'=>$detail,'harga'=>$price,'stok'=>$stock,'berat'=>$weight,'foto'=>'images/'.$image.'.jpg']);
        }
    }
}
