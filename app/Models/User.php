<?php
// app/Models/User.php (ubah $fillable dan tambahkan helper)
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function customer() { return $this->hasOne(Customer::class); }
    public function isOwner(): bool { return $this->role === 'owner'; }
    public function isKaryawan(): bool { return $this->role === 'karyawan'; }
    public function isPelanggan(): bool { return $this->role === 'pelanggan'; }
}