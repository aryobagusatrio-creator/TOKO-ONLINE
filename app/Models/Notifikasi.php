<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $fillable = [
        'user_id',
        'pesanan_id',
        'judul',
        'pesan',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public static function kirim(?int $userId, string $judul, string $pesan, ?int $pesananId = null): ?self
    {
        if (!$userId) {
            return null;
        }

        return self::create([
            'user_id' => $userId,
            'pesanan_id' => $pesananId,
            'judul' => $judul,
            'pesan' => $pesan,
            'is_read' => false,
        ]);
    }
}
