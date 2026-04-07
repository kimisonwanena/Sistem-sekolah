<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengumuman', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('status');
            $table->string('tipe_file')->nullable()->after('file_path'); // foto/video
            $table->string('video_url')->nullable()->after('tipe_file');
        });
    }

    public function down(): void
    {
        Schema::table('pengumuman', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'tipe_file', 'video_url']);
        });
    }
};
