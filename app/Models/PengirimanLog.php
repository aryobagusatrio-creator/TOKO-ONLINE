<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengirimanLog extends Model
{
    protected $table = 'pengiriman_log';

    protected $fillable = [
        'pesanan_id',
        'tahap',
        'aktivitas',
        'lokasi',
        'keterangan',
        'waktu',
    ];

    protected $casts = [
        'tahap' => 'integer',
        'waktu' => 'datetime',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}
