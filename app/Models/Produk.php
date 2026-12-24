<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Produk extends Model {
    protected $table = 'produk';
    protected $fillable = ['kategori_id','user_id','status','nama_produk','detail','harga','stok','berat','foto'];
    protected $casts = ['status'=>'boolean','harga'=>'float','berat'=>'float','stok'=>'integer'];
    public function kategori() { return $this->belongsTo(Kategori::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function fotos() { return $this->hasMany(FotoProduk::class); }
    public function reviews() { return $this->hasMany(ReviewProduk::class)->latest(); }
}
