<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewProduk extends Model
{
    protected $table = 'review_produk';

    protected $fillable = [
        'produk_id',
        'user_id',
        'pesanan_id',
        'item_pesanan_id',
        'rating',
        'ulasan',
        'foto',
        'video',
        'verified_purchase',
    ];

    protected $casts = [
        'rating' => 'integer',
        'item_pesanan_id' => 'integer',
        'verified_purchase' => 'boolean',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}
