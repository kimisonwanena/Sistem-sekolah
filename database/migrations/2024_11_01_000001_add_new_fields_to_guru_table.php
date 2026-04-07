<?php
// Migration untuk menambahkan field baru ke tabel guru
// Menambahkan: tempat_lahir, status_pegawai, pangkat_golongan, 
// no_sk_cpns, no_sk_kontrak, no_sk_honor, no_sk_terait, pendidikan_terakhir

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration - Menambahkan kolom baru ke tabel guru
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            // Tempat lahir guru
            $table->string('tempat_lahir', 100)->nullable()->after('nama');
            
            // Status pegawai (Tetap, Kontrak, Honorer, dll)
            $table->string('status_pegawai', 50)->nullable()->after('tgl_lahir');
            
            // Pangkat/Golongan Ruang (contoh: III/a, IV/b)
            $table->string('pangkat_golongan', 50)->nullable()->after('status_pegawai');
            
            // No SK Cpns
            $table->string('no_sk_cpns', 50)->nullable()->after('pangkat_golongan');
            
            // No SK Kontrak
            $table->string('no_sk_kontrak', 50)->nullable()->after('no_sk_cpns');
            
            // No SK Honor Pertama
            $table->string('no_sk_honor', 50)->nullable()->after('no_sk_kontrak');
            
            // No SK Teraikir (Tugas Akhir)
            $table->string('no_sk_terait', 50)->nullable()->after('no_sk_honor');
            
            // Pendidikan terakhir (S1, S2, S3, D4, dll)
            $table->string('pendidikan_terakhir', 50)->nullable()->after('no_sk_terait');
        });
    }

    /**
     * Membatalkan migration - Menghapus kolom yang ditambahkan
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->dropColumn([
                'tempat_lahir',
                'status_pegawai',
                'pangkat_golongan',
                'no_sk_cpns',
                'no_sk_kontrak',
                'no_sk_honor',
                'no_sk_terait',
                'pendidikan_terakhir',
            ]);
        });
    }
};
