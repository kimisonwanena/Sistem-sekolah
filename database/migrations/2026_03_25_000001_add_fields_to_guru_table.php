<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('guru', function (Blueprint $table) {
            if (!Schema::hasColumn('guru', 'tempat_lahir')) {
                $table->string('tempat_lahir', 100)->nullable();
            }
            if (!Schema::hasColumn('guru', 'status_pegawai')) {
                $table->string('status_pegawai', 50)->nullable();
            }
            if (!Schema::hasColumn('guru', 'pangkat_golang')) {
                $table->string('pangkat_golang', 50)->nullable();
            }
            if (!Schema::hasColumn('guru', 'no_sk_cpns')) {
                $table->string('no_sk_cpns', 50)->nullable();
            }
            if (!Schema::hasColumn('guru', 'no_sk_kontrak')) {
                $table->string('no_sk_kontrak', 50)->nullable();
            }
            if (!Schema::hasColumn('guru', 'no_sk_honor')) {
                $table->string('no_sk_honor', 50)->nullable();
            }
            if (!Schema::hasColumn('guru', 'no_sk_terait')) {
                $table->string('no_sk_terait', 50)->nullable();
            }
            if (!Schema::hasColumn('guru', 'pendidikan_terakhir')) {
                $table->string('pendidikan_terakhir', 50)->nullable();
            }
            if (!Schema::hasColumn('guru', 'foto')) {
                $table->string('foto', 255)->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->dropColumn([
                'tempat_lahir',
                'status_pegawai', 
                'pangkat_golang',
                'no_sk_cpns',
                'no_sk_kontrak',
                'no_sk_honor',
                'no_sk_terait',
                'pendidikan_terakhir',
                'foto'
            ]);
        });
    }
};
