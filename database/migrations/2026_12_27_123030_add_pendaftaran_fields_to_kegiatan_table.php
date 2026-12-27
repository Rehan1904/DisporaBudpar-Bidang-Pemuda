<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kegiatan', function (Blueprint $table) {
            $table->boolean('buka_pendaftaran')->default(false)->after('gambar');
            $table->date('batas_pendaftaran')->nullable()->after('buka_pendaftaran');
        });
    }

    public function down(): void
    {
        Schema::table('kegiatan', function (Blueprint $table) {
            $table->dropColumn(['buka_pendaftaran', 'batas_pendaftaran']);
        });
    }
};
