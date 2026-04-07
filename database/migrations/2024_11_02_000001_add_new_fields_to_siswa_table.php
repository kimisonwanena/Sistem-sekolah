<?php
// Migration untuk menambahkan field baru ke tabel siswa
// Menambahkan: nik, agama, rt, rw, dusun, kecamatan, kode_pos, 
// jenis_tinggal, jalan_transportasi, shkun, penerima_kps, no_kps

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Menjalankan migration - Menambahkan kolom baru ke tabel siswa
     * 
     * @return void
     */
    public function up(): void
    {
        // Cek dan tambahkan kolom NIK jika belum ada
        if (!Schema::hasColumn('siswa', 'nik')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->string('nik', 20)->nullable()->after('nis');
            });
        }
        
        // Cek dan tambahkan kolom agama jika belum ada
        if (!Schema::hasColumn('siswa', 'agama')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->string('agama', 20)->nullable()->after('nik');
            });
        }
        
        // Cek dan tambahkan kolom RT jika belum ada
        if (!Schema::hasColumn('siswa', 'rt')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->string('rt', 10)->nullable()->after('alamat');
            });
        }
        
        // Cek dan tambahkan kolom RW jika belum ada
        if (!Schema::hasColumn('siswa', 'rw')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->string('rw', 10)->nullable()->after('rt');
            });
        }
        
        // Cek dan tambahkan kolom dusun jika belum ada
        if (!Schema::hasColumn('siswa', 'dusun')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->string('dusun', 100)->nullable()->after('rw');
            });
        }
        
        // Cek dan tambahkan kolom kecamatan jika belum ada
        if (!Schema::hasColumn('siswa', 'kecamatan')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->string('kecamatan', 100)->nullable()->after('dusun');
            });
        }
        
        // Cek dan tambahkan kolom kode_pos jika belum ada
        if (!Schema::hasColumn('siswa', 'kode_pos')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->string('kode_pos', 10)->nullable()->after('kecamatan');
            });
        }
        
        // Cek dan tambahkan kolom jenis_tinggal jika belum ada
        if (!Schema::hasColumn('siswa', 'jenis_tinggal')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->string('jenis_tinggal', 50)->nullable()->after('kode_pos');
            });
        }
        
        // Cek dan tambahkan kolom jalan_transportasi jika belum ada
        if (!Schema::hasColumn('siswa', 'jalan_transportasi')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->string('jalan_transportasi', 100)->nullable()->after('jenis_tinggal');
            });
        }
        
        // Cek dan tambahkan kolom shkun jika belum ada
        if (!Schema::hasColumn('siswa', 'shkun')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->string('shkun', 50)->nullable()->after('jalan_transportasi');
            });
        }
        
        // Cek dan tambahkan kolom penerima_kps jika belum ada
        if (!Schema::hasColumn('siswa', 'penerima_kps')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->enum('penerima_kps', ['Ya', 'Tidak'])->default('Tidak')->after('shkun');
            });
        }
        
        // Cek dan tambahkan kolom no_kps jika belum ada
        if (!Schema::hasColumn('siswa', 'no_kps')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->string('no_kps', 50)->nullable()->after('penerima_kps');
            });
        }
    }

    /**
     * Membatalkan migration - Menghapus kolom yang ditambahkan
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->dropColumn([
                'nik',
                'agama',
                'rt',
                'rw',
                'dusun',
                'kecamatan',
                'kode_pos',
                'jenis_tinggal',
                'jalan_transportasi',
                'shkun',
                'penerima_kps',
                'no_kps',
            ]);
        });
    }
};
