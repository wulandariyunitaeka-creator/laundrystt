<?php
namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Pemilik Laundry', 'email' => 'owner@laundry.test',
            'phone' => '081200000001', 'password' => 'password', 'role' => 'owner',
        ]);
        User::create([
            'name' => 'Kasir Satu', 'email' => 'karyawan@laundry.test',
            'phone' => '081200000002', 'password' => 'password', 'role' => 'karyawan',
        ]);

        $services = [
            ['Cuci Kering', 'kg', 5000],
            ['Cuci Setrika', 'kg', 7000],
            ['Setrika Saja', 'kg', 4000],
            ['Express (6 jam)', 'kg', 10000],
            ['Kilat 1 Hari', 'kg', 9000],
            ['Selimut', 'pcs', 20000],
            ['Bed Cover', 'pcs', 30000],
            ['Sepatu', 'pcs', 25000],
        ];
        foreach ($services as [$name, $unit, $price]) {
            Service::create(['name' => $name, 'unit' => $unit, 'price' => $price]);
        }
    }
}