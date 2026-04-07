<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FasilitasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Clear existing data
        Fasilitas::truncate();
        
        // Insert Fasilitas
        $fasilitas = [
            [
                'nama' => 'Ruang Kelas',
                'deskripsi' => 'Ruang kelas yang nyaman dengan kapasitas 30-35 siswa per kelas',
                'icon' => 'fa-chalkboard',
                'gambar' => null,
                'urutan' => 1,
                'kategori' => 'kelas',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Lab Komputer',
                'deskripsi' => 'Lab komputer dengan spesifikasi tinggi dan koneksi internet cepat',
                'icon' => 'fa-laptop',
                'gambar' => null,
                'urutan' => 2,
                'kategori' => 'laboratorium',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Perpustakaan',
                'deskripsi' => 'Koleksi buku lengkap dengan suasana belajar yang nyaman',
                'icon' => 'fa-book',
                'gambar' => null,
                'urutan' => 3,
                'kategori' => 'perpustakaan',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Lab IPA',
                'deskripsi' => 'Laboratorium IPA lengkap untuk praktikum siswa',
                'icon' => 'fa-flask',
                'gambar' => null,
                'urutan' => 4,
                'kategori' => 'laboratorium',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Lapangan Olahraga',
                'deskripsi' => 'Lapangan bola voli, basket, dan futsal yang luas',
                'icon' => 'fa-futbol',
                'gambar' => null,
                'urutan' => 5,
                'kategori' => 'olahraga',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Masjid',
                'deskripsi' => 'Tempat ibadah untuk kegiatan religius siswa',
                'icon' => 'fa-mosque',
                'gambar' => null,
                'urutan' => 6,
                'kategori' => 'ibadah',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        
        Fasilitas::insert($fasilitas);
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->command->info('Fasilitas seeded successfully!');
    }
}

