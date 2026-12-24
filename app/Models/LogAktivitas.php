<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';

    protected $fillable = [
        'user_id',
        'modul',
        'aksi',
        'deskripsi',
        'ip_address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function catat(string $modul, string $aksi, string $deskripsi, ?int $userId = null): void
    {
        static::create([
            'user_id' => $userId ?? auth()->id(),
            'modul' => $modul,
            'aksi' => $aksi,
            'deskripsi' => $deskripsi,
            'ip_address' => request()?->ip(),
        ]);
    }
}
