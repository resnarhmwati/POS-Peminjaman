<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kategori::insert([
            [
                'nama' => 'Laptop',
                'deskripsi' => 'Kategori untuk semua jenis laptop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'PC / Desktop',
                'deskripsi' => 'Kategori untuk semua jenis PC dan desktop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'USB / Flashdisk',
                'deskripsi' => 'Kategori untuk USB dan flashdisk',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Proyektor',
                'deskripsi' => 'Kategori untuk proyektor dan alat presentasi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Kabel & Aksesoris',
                'deskripsi' => 'Kategori untuk kabel, charger, dan aksesoris lainnya',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
