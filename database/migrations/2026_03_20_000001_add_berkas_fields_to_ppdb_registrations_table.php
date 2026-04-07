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
        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->string('ijazah_path')->nullable()->after('nik_ibu');
            $table->string('akta_lahir_path')->nullable()->after('ijazah_path');
            $table->string('ktp_ortu_path')->nullable()->after('akta_lahir_path');
            $table->string('kk_path')->nullable()->after('ktp_ortu_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->dropColumn(['ijazah_path', 'akta_lahir_path', 'ktp_ortu_path', 'kk_path']);
        });
    }
};

