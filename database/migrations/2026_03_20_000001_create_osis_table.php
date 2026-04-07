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
        Schema::create('osis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jabatan'); // Ketua, Wakil Ketua, Sekretaris, Bendahara, Seksi
            $table->string('kategori'); // pengurus, seksi
            $table->string('nama_jabatan')->nullable(); // Nama seksi (misal: Seksi Ibadah)
            $table->string('foto')->nullable();
            $table->string('kelas')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->integer('periode');
            $table->text('deskripsi')->nullable();
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('osis');
    }
};
