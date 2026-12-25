<?php
// app/Models/Customer.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['user_id', 'name', 'phone', 'address'];

    public function orders() { return $this->hasMany(Order::class); }

    // Seragamkan nomor: 62812... atau 812... menjadi 0812...
    public static function normalizePhone(string $phone): string
    {
        $d = preg_replace('/\D/', '', $phone);
        if (str_starts_with($d, '62')) $d = '0' . substr($d, 2);
        elseif (str_starts_with($d, '8')) $d = '0' . $d;
        return $d;
    }
}