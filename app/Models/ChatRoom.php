<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatRoom extends Model
{
    protected $table = 'chat_room';

    protected $fillable = [
        'user_id',
        'produk_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function messages()
    {
        return $this->hasMany(Pesan::class, 'chat_room_id')->orderBy('created_at')->orderBy('id');
    }

    public function latestMessage()
    {
        return $this->hasOne(Pesan::class, 'chat_room_id')->latestOfMany();
    }
}
