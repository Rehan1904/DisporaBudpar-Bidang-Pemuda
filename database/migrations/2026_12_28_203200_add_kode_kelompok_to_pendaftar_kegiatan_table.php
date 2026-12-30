<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftar_kegiatan', function (Blueprint $table) {
            $table->string('kode_kelompok', 40)->nullable()->index()->after('nama_tim');
        });
    }

    public function down(): void
    {
        Schema::table('pendaftar_kegiatan', function (Blueprint $table) {
            $table->dropIndex(['kode_kelompok']);
            $table->dropColumn('kode_kelompok');
        });
    }
};
