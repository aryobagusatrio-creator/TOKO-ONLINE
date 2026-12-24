<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use App\Models\{User,Kategori,Produk,Pesanan,ReviewProduk,Pesan,ChatRoom};
use App\Helpers\ImageHelper;
class TokoOnlineTest extends TestCase {
    use RefreshDatabase;
    public function test_public_catalog_and_filter(): void {
        $this->seed();
        $this->get('/')->assertOk()->assertSee('Studio Headphone');
        $this->get('/?q=Keyboard')->assertOk()->assertSee('Mechanical Keyboard')->assertDontSee('Classic Watch');
        $p=Produk::first(); $p->update(['status'=>false]);
        $this->get(route('katalog.show',$p))->assertNotFound();
    }
    public function test_admin_authentication_and_logout(): void {
        $this->seed();
        $this->get(route('backend.beranda'))->assertRedirect(route('login'));
        $this->post(route('login.process'),[])->assertSessionHasErrors(['email','password']);
        $this->post(route('login.process'),['email'=>'admin','password'=>'wrong'])->assertSessionHasErrors('email');
        $this->post(route('login.process'),['email'=>'admin@gmail.com','password'=>'wrong'])->assertSessionHasErrors('email');
        $this->post(route('login.process'),['email'=>'admin@gmail.com','password'=>'P@55word'])->assertRedirect(route('backend.beranda'));
        $this->get(route('backend.beranda'))->assertOk();
        $this->post(route('backend.logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
    public function test_inactive_rejected_and_customer_redirects_to_catalog(): void {
        $u=User::factory()->create(['status'=>false,'password'=>'password']);
        $this->post(route('login.process'),['email'=>$u->email,'password'=>'password'])->assertSessionHasErrors('email');
        $u->update(['status'=>true,'role'=>'2']);
        $this->post(route('login.process'),['email'=>$u->email,'password'=>'password'])->assertRedirect(route('katalog'));
        $this->actingAs($u)->get(route('backend.beranda'))->assertForbidden();
        $this->post(route('logout'))->assertRedirect(route('katalog'));
        $this->assertGuest();
    }
    public function test_user_crud_and_authorization(): void {
        $this->seed(); $admin=User::where('email','admin@gmail.com')->first(); $this->actingAs($admin);
        $this->get(route('backend.user.index'))->assertOk()->assertSee('+ Tambah User');
        $this->get(route('backend.user.create'))->assertOk();
        $data=['nama'=>'Test User','email'=>'test@example.com','hp'=>'081234567891','role'=>'0','status'=>'1','password'=>'password123','password_confirmation'=>'password123'];
        $this->post(route('backend.user.store'),$data)->assertSessionHasErrors('foto');
        $this->post(route('backend.user.store'),$data+['foto'=>UploadedFile::fake()->image('petugas.png')])->assertRedirect(route('backend.user.index'));
        $u=User::where('email',$data['email'])->firstOrFail();
        $customerData=['nama'=>'Pembeli Baru','email'=>'customer@example.com','hp'=>'081234567892','role'=>'2','status'=>'1','password'=>'password123','password_confirmation'=>'password123'];
        $this->post(route('backend.user.store'),$customerData)->assertRedirect(route('backend.user.index'));
        $customer=User::where('email',$customerData['email'])->firstOrFail();
        $this->assertNull($customer->foto);
        $this->get(route('backend.user.edit',$u))->assertOk();
        $this->put(route('backend.user.update',$u),array_merge($data,['nama'=>'Changed','password'=>'','password_confirmation'=>'']))->assertRedirect(route('backend.user.index'));
        $this->assertDatabaseHas('user',['id'=>$u->id,'nama'=>'Changed']);
        $this->delete(route('backend.user.destroy',$u))->assertRedirect();
        $this->assertDatabaseMissing('user',['id'=>$u->id]);
        $this->delete(route('backend.user.destroy',$admin))->assertSessionHas('error');

        $staff=User::where('email','staff@gmail.com')->first();
        $this->actingAs($staff);
        $this->get(route('backend.user.index'))
            ->assertOk()
            ->assertSee('Pembeli Baru')
            ->assertDontSee('+ Tambah User')
            ->assertDontSee('<th class="no-sort">Aksi</th>',false)
            ->assertDontSee('btn-danger')
            ->assertDontSee($customer->password);
        $this->get(route('backend.user.create'))->assertForbidden();
        $this->post(route('backend.user.store'),$customerData+['email'=>'customer2@example.com'])->assertForbidden();
        $this->get(route('backend.user.edit',$customer))->assertForbidden();
        $this->put(route('backend.user.update',$customer),$customerData)->assertForbidden();
        $this->delete(route('backend.user.destroy',$customer))->assertForbidden();
        $this->get(route('backend.user.edit',$admin))->assertForbidden();
    }
    public function test_category_crud_and_product_protection(): void {
        $this->seed(); $this->actingAs(User::first());
        $this->get(route('backend.kategori.index'))->assertOk();
        $this->get(route('backend.kategori.create'))->assertOk();
        $this->post(route('backend.kategori.store'),['nama_kategori'=>'Tes'])->assertRedirect(route('backend.kategori.index'));
        $k=Kategori::where('nama_kategori','Tes')->firstOrFail();
        $this->get(route('backend.kategori.edit',$k))->assertOk();
        $this->put(route('backend.kategori.update',$k),['nama_kategori'=>'Tes baru'])->assertRedirect();
        $this->assertDatabaseHas('kategori',['id'=>$k->id,'nama_kategori'=>'Tes baru']);
        $this->delete(route('backend.kategori.destroy',$k))->assertRedirect();
        $this->assertDatabaseMissing('kategori',['id'=>$k->id]);
        $this->delete(route('backend.kategori.destroy',Kategori::first()))->assertSessionHas('error');
    }
    public function test_product_crud_and_extra_images(): void {
        $this->seed(); $this->actingAs(User::first());
        $this->get(route('backend.produk.index'))->assertOk()->assertDontSee('Update Stok Cepat')->assertDontSee('>Gambar<',false);
        $katAudio=Kategori::where('nama_kategori','Audio')->firstOrFail();
        $this->get(route('backend.produk.index',['kategori_id'=>$katAudio->id]))->assertOk()->assertSee('Studio Headphone')->assertDontSee('Mechanical Keyboard');
        Produk::where('nama_produk','Studio Headphone')->update(['stok'=>0]);
        $this->get(route('backend.produk.index',['stok'=>'habis']))->assertOk()->assertSee('Studio Headphone')->assertDontSee('Mechanical Keyboard');
        $this->actingAs(User::where('email','staff@gmail.com')->firstOrFail())->get(route('backend.produk.index'))->assertOk()->assertDontSee('Pengelola');
        $this->actingAs(User::first());
        $this->get(route('backend.produk.create'))->assertOk();
        $data=['nama_produk'=>'Produk Tes','kategori_id'=>Kategori::first()->id,'detail'=>'<p><strong>Detail</strong></p><script>alert(1)</script>','harga'=>45000,'stok'=>12,'berat'=>0.5,'status'=>'1'];
        $this->post(route('backend.produk.store'),$data)->assertSessionHasErrors('foto');
        $this->post(route('backend.produk.store'),$data+['foto'=>UploadedFile::fake()->image('test.png')])->assertRedirect(route('backend.produk.index'));
        $p=Produk::where('nama_produk','Produk Tes')->firstOrFail();
        $this->assertStringNotContainsString('<script>',$p->detail);
        $this->assertFileExists(public_path($p->foto));
        $this->get(route('backend.produk.show',$p))->assertOk();
        $this->get(route('backend.produk.edit',$p))->assertOk();
        $this->put(route('backend.produk.update',$p),array_merge($data,['harga'=>50000]))->assertRedirect();
        $this->assertDatabaseHas('produk',['id'=>$p->id,'harga'=>50000]);
        $this->post(route('backend.produk.foto.store',$p),['foto'=>UploadedFile::fake()->image('extra.png')])->assertRedirect();
        $foto=$p->fotos()->firstOrFail(); $this->assertFileExists(public_path($foto->foto));
        $this->delete(route('backend.produk.foto.destroy',[$p,$foto]))->assertRedirect();
        $this->assertFileDoesNotExist(public_path($foto->foto));
        $this->delete(route('backend.produk.destroy',$p))->assertRedirect();
        $this->assertFileDoesNotExist(public_path($p->foto));
        $this->assertDatabaseMissing('produk',['id'=>$p->id]);
    }
    public function test_reports_and_date_validation(): void {
        $this->seed(); $admin=User::where('email','admin@gmail.com')->first(); $this->actingAs($admin);
        foreach(['user','produk'] as $type){
            $this->get(route('backend.laporan.form'.$type))->assertOk();
            $this->get(route('backend.laporan.cetak'.$type,['tanggal_awal'=>now()->subDay()->toDateString(),'tanggal_akhir'=>now()->toDateString()]))->assertOk()->assertSee('Jumlah data:');
            $this->get(route('backend.laporan.cetak'.$type,['tanggal_awal'=>'2025-12-01','tanggal_akhir'=>'2025-01-01']))->assertSessionHasErrors('tanggal_akhir');
        }
        $produk=Produk::firstOrFail();
        $staff=User::where('email','staff@gmail.com')->firstOrFail();
        $customer=User::factory()->create(['role'=>'2','status'=>true]);
        $pesanan=Pesanan::create([
            'kode_pesanan'=>'INV-TEST-0001',
            'user_id'=>$customer->id,
            'produk_id'=>$produk->id,
            'nama_penerima'=>$customer->nama,
            'no_telp'=>'081234567899',
            'alamat'=>'Jl. Mawar No. 1',
            'qty'=>2,
            'harga_satuan'=>$produk->harga,
            'subtotal'=>$produk->harga*2,
            'proteksi_kerusakan'=>false,
            'biaya_proteksi'=>0,
            'opsi_pengiriman'=>'reguler',
            'biaya_pengiriman'=>10000,
            'metode_pembayaran'=>'qris',
            'bank'=>null,
            'total'=>($produk->harga*2)+10000,
            'status'=>'sudah_dibayar',
            'paid_at'=>now(),
        ]);
        // Super Admin mengakses backend tidak otomatis mengisi staff_id
        $this->get(route('backend.transaksi.index'))->assertOk()->assertDontSee('Staff yang Melayani');
        $this->assertDatabaseHas('pesanan',['id'=>$pesanan->id,'staff_id'=>null]);
        // Saat Staff online/berjaga di backend, pesanan yang belum dilayani otomatis dilayani oleh Staff tersebut
        $this->actingAs($staff)->get(route('backend.beranda'))->assertOk();
        $this->assertDatabaseHas('pesanan',['id'=>$pesanan->id,'staff_id'=>$staff->id]);
        $this->assertNotNull($staff->fresh()->last_seen_at);
        // Checkout saat Staff online otomatis mencatat staff_id
        $this->actingAs($customer)->post(route('checkout.store',$produk),[
            'nama_penerima'=>$customer->nama,
            'no_telp'=>'081234567898',
            'alamat'=>'Jl. Melati No. 2',
            'qty'=>1,
            'opsi_pengiriman'=>'reguler',
            'metode_pembayaran'=>'qris',
        ])->assertRedirect();
        $autoOrder=Pesanan::where('no_telp','081234567898')->firstOrFail();
        $this->assertSame($staff->id,$autoOrder->staff_id);
        $this->actingAs($staff);

        $awal=now()->subDay()->toDateString();
        $akhir=now()->toDateString();
        $this->get(route('backend.laporan.formpenjualan',['tanggal_awal'=>$awal,'tanggal_akhir'=>$akhir,'staff_id'=>$staff->id,'metode_pembayaran'=>'qris']))
            ->assertOk()
            ->assertSee('INV-TEST-0001')
            ->assertSee($staff->nama)
            ->assertSee('Total Hasil Penjualan')
            ->assertSee('Total Harga Produk');
        $this->get(route('backend.laporan.formpenjualan',['tanggal_awal'=>$awal,'tanggal_akhir'=>$akhir,'metode_pembayaran'=>'atm']))
            ->assertOk()
            ->assertDontSee('INV-TEST-0001');
        $this->get(route('backend.laporan.cetakpenjualan',['tanggal_awal'=>$awal,'tanggal_akhir'=>$akhir,'staff_id'=>$staff->id]))
            ->assertOk()
            ->assertSee('Cetak / Simpan PDF')
            ->assertSee('INV-TEST-0001')
            ->assertSee($staff->nama);
        $this->get(route('backend.laporan.cetakpenjualan',['tanggal_awal'=>'2025-12-01','tanggal_akhir'=>'2025-01-01']))
            ->assertSessionHasErrors('tanggal_akhir');
    }
    public function test_customer_review_chat_and_shipping_status_flow(): void {
        $this->seed();
        $staff=User::where('email','staff@gmail.com')->firstOrFail();
        $customer=User::factory()->create(['role'=>'2','status'=>true]);
        $produk=Produk::firstOrFail();

        // 1. Customer yang belum membeli / belum menerima produk TIDAK bisa memberi ulasan
        $this->actingAs($customer)->post(route('review.store',$produk),[
            'rating'=>5,
            'ulasan'=>'Belum beli tapi coba review',
        ])->assertForbidden();
        $this->get(route('katalog.show',$produk))->assertOk()->assertDontSee('Kirim Ulasan');

        // 2. Customer kirim pesan tanya barang ke admin/staff (terpisah per produk!)
        $produk2=Produk::where('id','!=',$produk->id)->firstOrFail();
        $this->post(route('customer.pesan.store'),[
            'produk_id'=>$produk->id,
            'isi'=>'Halo kak, apakah stok produk A masih tersedia?',
        ])->assertRedirect();
        $this->post(route('customer.pesan.store'),[
            'produk_id'=>$produk2->id,
            'isi'=>'Halo kak, apakah produk B ada garansi?',
        ])->assertRedirect();

        $roomA=ChatRoom::where('user_id',$customer->id)->where('produk_id',$produk->id)->firstOrFail();
        $roomB=ChatRoom::where('user_id',$customer->id)->where('produk_id',$produk2->id)->firstOrFail();
        $this->assertNotSame($roomA->id,$roomB->id);

        // Pastikan percakapan antarproduk tidak tercampur
        $this->get(route('customer.pesan.room',$roomA))
            ->assertOk()
            ->assertSee($produk->nama_produk)
            ->assertSee('ID Produk: #'.$produk->id)
            ->assertSee('Halo kak, apakah stok produk A masih tersedia?')
            ->assertDontSee('Halo kak, apakah produk B ada garansi?');
        $this->get(route('customer.pesan.room',$roomB))
            ->assertOk()
            ->assertSee($produk2->nama_produk)
            ->assertSee('Halo kak, apakah produk B ada garansi?')
            ->assertDontSee('Halo kak, apakah stok produk A masih tersedia?');

        // 3. Buat pesanan (status masih dikemas -> belum diterima, tetap tidak bisa review)
        $pesanan=Pesanan::create([
            'kode_pesanan'=>'INV-SHIP-0001',
            'user_id'=>$customer->id,
            'staff_id'=>$staff->id,
            'produk_id'=>$produk->id,
            'nama_penerima'=>$customer->nama,
            'no_telp'=>'081234567897',
            'alamat'=>'Jl. Anggrek No. 5',
            'qty'=>1,
            'harga_satuan'=>$produk->harga,
            'subtotal'=>$produk->harga,
            'proteksi_kerusakan'=>false,
            'biaya_proteksi'=>0,
            'opsi_pengiriman'=>'reguler',
            'biaya_pengiriman'=>10000,
            'metode_pembayaran'=>'qris',
            'bank'=>null,
            'total'=>$produk->harga+10000,
            'status'=>'sudah_dibayar',
            'status_pengiriman'=>'dikemas',
            'paid_at'=>now(),
        ]);
        $this->actingAs($customer)->post(route('review.store',$produk),[
            'rating'=>5,
            'ulasan'=>'Belum diterima tapi coba review',
        ])->assertForbidden();

        // 4. Staff melihat pesan per ruang chat produk & membalas, layani pesanan, dan update pengiriman
        $this->actingAs($staff);
        $this->get(route('backend.pesan.index'))->assertOk()->assertSee($customer->nama)->assertSee($produk->nama_produk);
        $this->get(route('backend.pesan.show',$roomA))->assertOk()->assertSee('Halo kak, apakah stok produk A masih tersedia?');
        $this->post(route('backend.pesan.reply',$roomA),['isi'=>'Halo, stok produk A masih ready ya kak!'])->assertRedirect(route('backend.pesan.show',$roomA));
        $this->get(route('backend.pemesanan.index'))->assertOk()->assertSee('INV-SHIP-0001')->assertSee('Lacak')->assertDontSee('Layani');
        $this->get(route('backend.transaksi.index'))->assertOk()->assertSee('INV-SHIP-0001');
        $this->patch(route('backend.pemesanan.pengiriman',$pesanan),['tahap_pengiriman'=>6])->assertRedirect();
        $this->assertDatabaseHas('pesanan',['id'=>$pesanan->id,'tahap_pengiriman'=>6,'status_pengiriman'=>'transit_dc']);
        $this->assertDatabaseHas('notifikasi',['user_id'=>$customer->id,'pesanan_id'=>$pesanan->id,'judul'=>'Paket Tiba di Pusat Sortir!']);

        // Update ke status yang sama TIDAK boleh mengirim notifikasi duplikat
        $countBefore=\App\Models\Notifikasi::where('pesanan_id',$pesanan->id)->count();
        $this->patch(route('backend.pemesanan.pengiriman',$pesanan),['tahap_pengiriman'=>6])->assertRedirect();
        $this->assertSame($countBefore,\App\Models\Notifikasi::where('pesanan_id',$pesanan->id)->count());

        // 5. Setelah paket diterima (tahap 10 / diterima), customer BARU bisa mengirim ulasan (rating, ulasan, foto)
        $this->patch(route('backend.pemesanan.pengiriman',$pesanan),['tahap_pengiriman'=>10])->assertRedirect();
        $this->actingAs($customer);
        $this->get(route('customer.pesan.index'))->assertOk()->assertSee('1 baru')->assertSee($produk->nama_produk);
        $this->get(route('customer.pesan.room',$roomA))->assertOk()->assertSee('Halo, stok produk A masih ready ya kak!');
        $this->get(route('customer.pesan.room',$roomB))->assertOk()->assertDontSee('Halo, stok produk A masih ready ya kak!');
        $this->get(route('customer.notifikasi.index'))->assertOk()->assertSee('Paket Tiba di Pusat Sortir!')->assertSee('Paket Berhasil Diterima!')->assertSee('Ekspedisi:');
        $this->post(route('customer.notifikasi.readAll'))->assertRedirect();
        $this->assertSame(0,\App\Models\Notifikasi::where('user_id',$customer->id)->where('is_read',false)->count());
        $this->get(route('customer.pesanan.index'))->assertOk()->assertSee('INV-SHIP-0001')->assertSee('Berikan Penilaian');
        $this->post(route('review.store',$produk),[
            'pesanan_id'=>$pesanan->id,
            'rating'=>5,
            'ulasan'=>'Barangnya mantap dan pengiriman cepat!',
            'foto'=>UploadedFile::fake()->image('review.png'),
        ])->assertRedirect(route('katalog.show',$produk).'#ulasan');
        $review=ReviewProduk::firstOrFail();
        $this->assertTrue($review->verified_purchase);
        $this->assertSame($pesanan->id,$review->pesanan_id);
        $this->assertSame($pesanan->id,$review->item_pesanan_id);
        $this->assertFileExists(public_path($review->foto));
        $this->get(route('katalog.show',$produk))
            ->assertOk()
            ->assertSee('Barangnya mantap dan pengiriman cepat!')
            ->assertSee('Pembelian Terverifikasi')
            ->assertDontSee('Berikan Penilaian');

        // 6. Sudah memberikan ulasan pada item transaksi -> tidak bisa mengirim ulasan kedua
        $this->post(route('review.store',$produk),[
            'pesanan_id'=>$pesanan->id,
            'rating'=>4,
            'ulasan'=>'Mencoba mengirim ulasan kedua untuk transaksi yang sama.',
        ])->assertForbidden();

        // 7. Membeli produk sama di transaksi berbeda -> setelah diterima bisa memberi ulasan baru
        $pesanan2=Pesanan::create([
            'kode_pesanan'=>'INV-SHIP-0002',
            'user_id'=>$customer->id,
            'staff_id'=>$staff->id,
            'produk_id'=>$produk->id,
            'nama_penerima'=>$customer->nama,
            'no_telp'=>'081234567897',
            'alamat'=>'Jl. Anggrek No. 5',
            'qty'=>1,
            'harga_satuan'=>$produk->harga,
            'subtotal'=>$produk->harga,
            'proteksi_kerusakan'=>false,
            'biaya_proteksi'=>0,
            'opsi_pengiriman'=>'reguler',
            'biaya_pengiriman'=>10000,
            'metode_pembayaran'=>'qris',
            'bank'=>null,
            'total'=>$produk->harga+10000,
            'status'=>'sudah_dibayar',
            'status_pengiriman'=>'dikirim_kurir',
            'tahap_pengiriman'=>5,
            'paid_at'=>now(),
        ]);
        // Sedang dalam pengiriman -> belum bisa ulas transaksi ke-2
        $this->post(route('review.store',$produk),[
            'pesanan_id'=>$pesanan2->id,
            'rating'=>4,
            'ulasan'=>'Belum sampai tapi coba kirim ulasan kedua.',
        ])->assertForbidden();
        // Setelah diterima -> bisa beri ulasan kedua (tanpa teks ulasan, hanya rating bintang)
        $pesanan2->catatTahapPengiriman(10);
        $this->get(route('katalog.show',$produk))->assertOk()->assertSee('Berikan Penilaian');
        $this->post(route('review.store',$produk),[
            'pesanan_id'=>$pesanan2->id,
            'rating'=>4,
            'ulasan'=>'',
        ])->assertRedirect(route('katalog.show',$produk).'#ulasan');
        $this->assertSame(2,ReviewProduk::where('produk_id',$produk->id)->count());
        $this->get(route('katalog.show',$produk))
            ->assertOk()
            ->assertSee('4.5')
            ->assertSee('2 ulasan')
            ->assertDontSee('Berikan Penilaian');

        $this->actingAs($staff)->get(route('backend.review.index'))->assertOk()->assertSee('Barangnya mantap dan pengiriman cepat!');

        // Cleanup uploaded review photo
        $this->actingAs($staff)->delete(route('backend.review.destroy',$review))->assertRedirect();
        $this->assertFileDoesNotExist(public_path($review->foto));
    }
    public function test_shopee_style_shipping_tracking_and_receipt_confirmation(): void {
        $this->seed();
        $staff=User::where('email','staff@gmail.com')->firstOrFail();
        $customer=User::factory()->create(['role'=>'2','status'=>true]);
        $produk=Produk::firstOrFail();

        // Checkout dengan alamat lengkap (kecamatan, kota, provinsi, kode pos)
        $this->actingAs($customer)->post(route('checkout.store',$produk),[
            'nama_penerima'=>'Budi Santoso',
            'no_telp'=>'081234567895',
            'alamat'=>'Jl. Sudirman No. 10',
            'kecamatan'=>'Kebayoran Baru',
            'kota'=>'Jakarta Selatan',
            'provinsi'=>'DKI Jakarta',
            'kode_pos'=>'12190',
            'qty'=>1,
            'opsi_pengiriman'=>'reguler',
            'metode_pembayaran'=>'qris',
        ])->assertRedirect();

        $pesanan=Pesanan::where('nama_penerima','Budi Santoso')->firstOrFail();
        $this->assertNotNull($pesanan->nomor_resi);
        $this->assertSame('SPX Express',$pesanan->ekspedisi);
        $this->assertSame(1,$pesanan->tahap_pengiriman);

        // Konfirmasi pembayaran -> naik ke tahap 2
        $this->post(route('checkout.confirm',$pesanan->kode_pesanan))->assertRedirect();
        $this->assertSame(2,$pesanan->fresh()->tahap_pengiriman);

        // Staff update ke tahap 6 (Paket tiba di pusat sortir)
        $this->actingAs($staff)->patch(route('backend.pemesanan.pengiriman',$pesanan),[
            'tahap_pengiriman'=>6,
        ])->assertRedirect();
        $pesanan->refresh();
        $this->assertSame(6,$pesanan->tahap_pengiriman);
        $this->assertSame('transit_dc',$pesanan->status_pengiriman);
        $this->assertNotNull($pesanan->tanggal_dikirim);

        // Customer membuka halaman Informasi Pengiriman ala Shopee
        $this->actingAs($customer)->get(route('pengiriman.show',$pesanan->kode_pesanan))
            ->assertOk()
            ->assertSee($pesanan->nomor_resi)
            ->assertSee('SPX Express')
            ->assertSee('Kebayoran Baru')
            ->assertSee('Jakarta Selatan')
            ->assertSee('DKI Jakarta')
            ->assertSee('12190')
            ->assertSee('Paket tiba di pusat sortir')
            ->assertSee('Salin Nomor Resi')
            ->assertSee('Hubungi Penjual')
            ->assertSee('Ajukan Komplain')
            ->assertSee('Pesanan Diterima');

        // Customer klik Pesanan Diterima -> tahap 10 (selesai)
        $this->post(route('pengiriman.terima',$pesanan->kode_pesanan))->assertRedirect(route('pengiriman.show',$pesanan->kode_pesanan));
        $pesanan->refresh();
        $this->assertSame(10,$pesanan->tahap_pengiriman);
        $this->assertSame('diterima',$pesanan->status_pengiriman);
        $this->get(route('pengiriman.show',$pesanan->kode_pesanan))
            ->assertOk()
            ->assertSee('Paket berhasil diterima')
            ->assertSee('Pengiriman Selesai');
    }
    public function test_marketplace_catalog_cart_wishlist_profile_and_tabs(): void {
        $this->seed();
        $customer=User::factory()->create(['role'=>'2','status'=>true,'hp'=>'081234567893']);
        $produk=Produk::where('nama_produk','Studio Headphone')->firstOrFail();

        // Katalog produk dengan filter harga & sorting
        $this->get(route('katalog.produk',['min_harga'=>300000,'sort'=>'harga_asc']))
            ->assertOk()
            ->assertSee('Studio Headphone')
            ->assertDontSee('Wireless Mouse');

        // Wishlist toggle & halaman wishlist
        $this->actingAs($customer);
        $this->post(route('wishlist.toggle',$produk))->assertRedirect();
        $this->get(route('wishlist.index'))->assertOk()->assertSee('Studio Headphone');
        $this->post(route('wishlist.toggle',$produk))->assertRedirect();
        $this->assertDatabaseMissing('wishlist',['user_id'=>$customer->id,'produk_id'=>$produk->id]);
        $this->get(route('wishlist.index'))->assertOk()->assertSee('Wishlist Anda masih kosong.');

        // Keranjang: tambah, ubah qty, hapus
        $this->post(route('keranjang.store',$produk),['qty'=>2])->assertRedirect();
        $this->get(route('keranjang.index'))->assertOk()->assertSee('Studio Headphone');
        $item=\App\Models\Keranjang::where('user_id',$customer->id)->where('produk_id',$produk->id)->firstOrFail();
        $this->patch(route('keranjang.update',$item),['qty'=>3])->assertRedirect();
        $this->assertSame(3,$item->fresh()->qty);
        $this->delete(route('keranjang.destroy',$item))->assertRedirect();
        $this->assertDatabaseMissing('keranjang',['id'=>$item->id]);

        // Profil pengguna: tampil & update
        $this->get(route('customer.profil.index'))->assertOk()->assertSee($customer->email);
        $this->put(route('customer.profil.update'),[
            'nama'=>'Pelanggan Modern',
            'hp'=>'081299988877',
            'alamat'=>'Jl. Kemang Raya No. 8',
        ])->assertRedirect(route('customer.profil.index'));
        $this->assertDatabaseHas('user',['id'=>$customer->id,'nama'=>'Pelanggan Modern']);

        // Tab Pesanan Saya
        foreach(['semua','belum_dibayar','dikemas','dikirim','selesai','dibatalkan'] as $tab){
            $this->get(route('customer.pesanan.index',['tab'=>$tab]))->assertOk();
        }
    }
}
