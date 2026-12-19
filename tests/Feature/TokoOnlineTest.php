<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use App\Models\{User,Kategori,Produk};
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
    public function test_inactive_and_customer_rejected(): void {
        $u=User::factory()->create(['status'=>false,'password'=>'password']);
        $this->post(route('login.process'),['email'=>$u->email,'password'=>'password'])->assertSessionHasErrors('email');
        $u->update(['status'=>true,'role'=>'2']);
        $this->post(route('login.process'),['email'=>$u->email,'password'=>'password'])->assertSessionHasErrors('email');
        $this->actingAs($u)->get(route('backend.beranda'))->assertForbidden();
    }
    public function test_user_crud_and_authorization(): void {
        $this->seed(); $admin=User::where('email','admin@gmail.com')->first(); $this->actingAs($admin);
        $this->get(route('backend.user.index'))->assertOk();
        $this->get(route('backend.user.create'))->assertOk();
        $data=['nama'=>'Test User','email'=>'test@example.com','hp'=>'081234567891','role'=>'0','status'=>'1','password'=>'password123','password_confirmation'=>'password123'];
        $this->post(route('backend.user.store'),$data)->assertRedirect(route('backend.user.index'));
        $u=User::where('email',$data['email'])->firstOrFail();
        $this->get(route('backend.user.edit',$u))->assertOk();
        $this->put(route('backend.user.update',$u),array_merge($data,['nama'=>'Changed','password'=>'','password_confirmation'=>'']))->assertRedirect(route('backend.user.index'));
        $this->assertDatabaseHas('user',['id'=>$u->id,'nama'=>'Changed']);
        $this->delete(route('backend.user.destroy',$u))->assertRedirect();
        $this->assertDatabaseMissing('user',['id'=>$u->id]);
        $this->delete(route('backend.user.destroy',$admin))->assertSessionHas('error');
        $this->actingAs(User::where('email','staff@gmail.com')->first())->get(route('backend.user.edit',$admin))->assertForbidden();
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
        $this->get(route('backend.produk.index'))->assertOk();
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
        $this->seed(); $this->actingAs(User::first());
        foreach(['user','produk'] as $type){
            $this->get(route('backend.laporan.form'.$type))->assertOk();
            $this->get(route('backend.laporan.cetak'.$type,['tanggal_awal'=>now()->subDay()->toDateString(),'tanggal_akhir'=>now()->toDateString()]))->assertOk()->assertSee('Jumlah data:');
            $this->get(route('backend.laporan.cetak'.$type,['tanggal_awal'=>'2025-12-01','tanggal_akhir'=>'2025-01-01']))->assertSessionHasErrors('tanggal_akhir');
        }
    }
}
