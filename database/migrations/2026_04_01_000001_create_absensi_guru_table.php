<?php
// Mendefinisikan namespace untuk migration ini
namespace Database\Migrations;

// Mengimpor class Migration dasar dari Laravel
use Illuminate\Database\Migrations\Migration;
// Mengimpor Blueprint untuk mendefinisikan struktur tabel
use Illuminate\Database\Schema\Blueprint;
// Mengimpor Schema untuk operasi tabel
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel absensi_guru
 * Tabel ini menyimpan data kehadiran/absensi guru
 */
return new class extends Migration
{
    /**
     * Menjalankan migration (membuat tabel)
     * 
     * @return void
     */
    public function up(): void
    {
        // Membuat tabel absensi_guru jika belum ada
        Schema::create('absensi_guru', function (Blueprint $table) {
            $table->id();                      // Primary key auto-increment
            $table->foreignId('guru_id')->constrained('guru')->onDelete('cascade'); // Foreign key ke tabel guru
            $table->date('tanggal');            // Tanggal absensi
            $table->string('hari', 20);         // Hari absensi (Senin-Sabtu)
            // Status kehadiran: hadir, sakit, izin, alpha
            $table->enum('status', ['hadir', 'sakit', 'izin', 'alpha']);
            $table->text('keterangan')->nullable(); // Keterangan tambahan (misal: surat dokter)
            $table->timestamps();                // Timestamps (created_at, updated_at)
        });
    }

    /**
     * Membatalkan migration (menghapus tabel)
     * 
     * @return void
     */
    public function down(): void
    {
        // Menghapus tabel absensi_guru
        Schema::dropIfExists('absensi_guru');
    }
};

