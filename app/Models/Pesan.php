<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    protected $table = 'pesan';

    protected $fillable = [
        'chat_room_id',
        'customer_id',
        'sender_id',
        'pengirim',
        'produk_id',
        'isi',
        'is_komplain',
        'kode_pesanan',
        'foto',
        'video',
        'is_read',
    ];

    protected $casts = [
        'is_komplain' => 'boolean',
        'is_read' => 'boolean',
    ];

    public function chatRoom()
    {
        return $this->belongsTo(ChatRoom::class, 'chat_room_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
