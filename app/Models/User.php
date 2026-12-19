<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use HasFactory, Notifiable;
    protected $table = 'user';
    protected $fillable = ['nama','email','role','status','password','hp','foto'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['status'=>'boolean','password'=>'hashed'];
    public function produk() { return $this->hasMany(Produk::class); }
    public function getRoleLabelAttribute(): string { return ['0'=>'Admin','1'=>'Super Admin','2'=>'Customer'][(string)$this->role] ?? '-'; }
}
