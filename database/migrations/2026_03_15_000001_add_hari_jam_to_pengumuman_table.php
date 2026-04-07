<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengumuman', function (Blueprint $table) {
            // Tambahkan kolom hari (Senin, Selasa, dll)
            $table->string('hari', 20)->nullable()->after('isi');
            
            // Tambahkan kolom jam (08:00, 10:00, dll)
            $table->time('jam')->nullable()->after('hari');
        });
    }

    public function down(): void
    {
        Schema::table('pengumuman', function (Blueprint $table) {
            $table->dropColumn(['hari', 'jam']);
        });
    }
};
