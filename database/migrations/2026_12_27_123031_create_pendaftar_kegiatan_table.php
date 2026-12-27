<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftar_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')
                ->constrained('kegiatan')
                ->restrictOnDelete();
            $table->string('nama');
            $table->string('email');
            $table->string('no_hp', 20);
            $table->string('nama_tim')->nullable();
            $table->string('asal_instansi')->nullable();
            $table->text('catatan')->nullable();
            $table->string('status_kehadiran', 30)->default('Belum Dicatat');
            $table->timestamps();

            // Satu identitas (nama + no_hp) hanya boleh terdaftar sekali per kegiatan.
            // Email boleh dipakai bersama oleh anggota satu tim.
            $table->unique(['kegiatan_id', 'nama', 'no_hp'], 'pendaftar_kegiatan_unik_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftar_kegiatan');
    }
};
