<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('foto')->nullable();
            $table->string('link_pendaftaran');
            $table->date('batas_pendaftaran');
            $table->string('penyelenggara')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('kategori')->nullable();      // Olahraga / Seni / Akademik / dll
            $table->date('tanggal_lomba')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};