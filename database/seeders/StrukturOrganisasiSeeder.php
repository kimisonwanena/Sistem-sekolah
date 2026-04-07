<?php

namespace Database\Seeders;

use App\Models\StrukturOrganisasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StrukturOrganisasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Clear existing data
        StrukturOrganisasi::truncate();
        
        // Insert Struktur Organisasi
        $strukturOrganisasi = [
            [
                'nama' => 'Drs. H. Ahmad Wijaya, M.Pd',
                'jabatan' => 'Kepala Sekolah',
                'nip' => '196501151990031001',
                'foto' => null,
                'deskripsi' => 'Kepala Sekolah',
                'urutan' => 1,
                'kategori' => 'kepala_sekolah',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Siti Rahayu, S.Pd, M.Si',
                'jabatan' => 'Wakasek Kurikulum',
                'nip' => '197505152005012001',
                'foto' => null,
                'deskripsi' => 'Wakasek Kurikulum',
                'urutan' => 2,
                'kategori' => 'wakasek',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Budi Santoso, S.Pd',
                'jabatan' => 'Wakasek Kesiswaan',
                'nip' => '198203152008011001',
                'foto' => null,
                'deskripsi' => 'Wakasek Kesiswaan',
                'urutan' => 3,
                'kategori' => 'wakasek',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        
        StrukturOrganisasi::insert($strukturOrganisasi);
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->command->info('Struktur Organisasi seeded successfully!');
    }
}

