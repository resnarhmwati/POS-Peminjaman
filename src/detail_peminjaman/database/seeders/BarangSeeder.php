<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Barang::insert([
            [
                'nama' => 'Laptop ASUS VivoBook 14',
                'stok' => 5,
                'id_kat' => 1,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Laptop HP Pavilion 15',
                'stok' => 3,
                'id_kat' => 1,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Laptop Lenovo ThinkPad',
                'stok' => 4,
                'id_kat' => 1,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'PC Desktop Dell OptiPlex',
                'stok' => 10,
                'id_kat' => 2,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'PC All-in-One HP',
                'stok' => 6,
                'id_kat' => 2,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Flashdisk SanDisk 32GB',
                'stok' => 20,
                'id_kat' => 3,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Flashdisk Kingston 64GB',
                'stok' => 15,
                'id_kat' => 3,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Proyektor Epson EB-X51',
                'stok' => 3,
                'id_kat' => 4,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Proyektor BenQ MS560',
                'stok' => 2,
                'id_kat' => 4,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Kabel HDMI 2M',
                'stok' => 25,
                'id_kat' => 5,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}