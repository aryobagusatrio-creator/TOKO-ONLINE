<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use HasFactory, Notifiable;
    public const ONLINE_MINUTES = 15;
    protected $table = 'user';
    protected $fillable = ['nama','email','role','status','last_seen_at','password','hp','alamat','foto'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['status'=>'boolean','last_seen_at'=>'datetime','password'=>'hashed'];
    public function produk() { return $this->hasMany(Produk::class); }
    public function getRoleLabelAttribute(): string { return ['0'=>'Admin','1'=>'Super Admin','2'=>'Customer'][(string)$this->role] ?? '-'; }
    public function isOnline(): bool { return (bool)($this->last_seen_at && $this->last_seen_at->gte(now()->subMinutes(self::ONLINE_MINUTES))); }
    public static function staffOnline(): ?self {
        return self::where('role','0')
            ->where('status',true)
            ->whereNotNull('last_seen_at')
            ->where('last_seen_at','>=',now()->subMinutes(self::ONLINE_MINUTES))
            ->orderByDesc('last_seen_at')
            ->first();
    }
}
