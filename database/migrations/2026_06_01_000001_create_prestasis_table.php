<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prestasis', function (Blueprint $table) {
            $table->id();
            $table->string('judul'); // Judul prestasi
            $table->string('peringkat'); // JUara 1, 2, 3, dll
            $table->string('tingkat'); // Tingkat kabupaten, provinsi, nasional
            $table->text('deskripsi'); // Deskripsi prestasi
            $table->string('kategori'); // Akademik, Non-Akademik
            $table->string('tahun'); // Tahun prestasi
            $table->string('gambar')->nullable(); // Gambar/poster prestasi
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestasis');
    }
};

