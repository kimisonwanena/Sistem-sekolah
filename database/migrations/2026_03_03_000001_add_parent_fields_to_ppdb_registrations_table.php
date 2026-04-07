<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom data orang tua ke tabel ppdb_registrations
     */
    public function up(): void
    {
        Schema::table('ppdb_registrations', function (Blueprint $table) {
            // Data Ayah
            $table->string('nama_ayah', 100)->nullable()->after('no_telp_ortu');
            $table->integer('tahun_lahir_ayah')->nullable()->after('nama_ayah');
            $table->string('jenjang_pendidikan_ayah', 50)->nullable()->after('tahun_lahir_ayah');
            $table->string('pekerjaan_ayah', 100)->nullable()->after('jenjang_pendidikan_ayah');
            $table->bigInteger('pendapatan_ayah')->nullable()->after('pekerjaan_ayah');
            $table->string('nik_ayah', 20)->nullable()->after('pendapatan_ayah');

            // Data Ibu
            $table->string('nama_ibu', 100)->nullable()->after('nik_ayah');
            $table->integer('tahun_lahir_ibu')->nullable()->after('nama_ibu');
            $table->string('jenjang_pendidikan_ibu', 50)->nullable()->after('tahun_lahir_ibu');
            $table->string('pekerjaan_ibu', 100)->nullable()->after('jenjang_pendidikan_ibu');
            $table->bigInteger('pendapatan_ibu')->nullable()->after('pekerjaan_ibu');
            $table->string('nik_ibu', 20)->nullable()->after('pendapatan_ibu');
        });
    }

    /**
     * Membatalkan perubahan migration
     */
    public function down(): void
    {
        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->dropColumn([
                'nama_ayah',
                'tahun_lahir_ayah',
                'jenjang_pendidikan_ayah',
                'pekerjaan_ayah',
                'pendapatan_ayah',
                'nik_ayah',
                'nama_ibu',
                'tahun_lahir_ibu',
                'jenjang_pendidikan_ibu',
                'pekerjaan_ibu',
                'pendapatan_ibu',
                'nik_ibu',
            ]);
        });
    }
};
