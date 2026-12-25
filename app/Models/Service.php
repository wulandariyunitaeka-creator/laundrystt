<?php
// app/Models/Service.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'unit', 'price', 'duration', 'description', 'badge', 'features', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}