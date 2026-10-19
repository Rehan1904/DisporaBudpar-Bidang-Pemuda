<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumentasi', function (Blueprint $table) {
            $table->id();
            // Nullable: dokumentasi bisa terkait kegiatan, atau berdiri sendiri (galeri umum)
            $table->foreignId('kegiatan_id')->nullable()
                  ->constrained('kegiatan')->nullOnDelete();
            $table->string('gambar');
            $table->string('nama')->nullable();
            $table->date('tanggal')->nullable();
            $table->integer('tahun')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumentasi');
    }
};