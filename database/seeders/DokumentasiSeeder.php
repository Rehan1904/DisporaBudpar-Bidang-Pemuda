<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use App\Models\Dokumentasi;
use Illuminate\Database\Seeder;

class DokumentasiSeeder extends Seeder
{
    public function run(): void
    {
        // Dokumentasi terkait kegiatan (relasi kegiatan_id)
        $petaKegiatan = [
            'Pelatihan Kewirausahaan Pemuda' => [
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+1', 'tanggal' => '2025-02-10'],
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+2', 'tanggal' => '2025-02-10'],
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+3', 'tanggal' => '2025-02-10'],
            ],
            'Bakti Sosial Pemuda' => [
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+1', 'tanggal' => '2025-02-15'],
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+2', 'tanggal' => '2025-02-15'],
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+3', 'tanggal' => '2025-02-15'],
            ],
            'Lomba Futsal Pemuda' => [
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+1', 'tanggal' => '2025-02-20'],
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+2', 'tanggal' => '2025-02-20'],
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+3', 'tanggal' => '2025-02-20'],
            ],
            'Rapat Koordinasi Kelompok Pemuda' => [
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+1', 'tanggal' => '2025-02-22'],
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+2', 'tanggal' => '2025-02-22'],
            ],
            'Workshop Kepemimpinan Pemuda' => [
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+1', 'tanggal' => '2025-03-05'],
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+2', 'tanggal' => '2025-03-05'],
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+3', 'tanggal' => '2025-03-05'],
            ],
            'Peringatan Hari Sumpah Pemuda' => [
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+1', 'tanggal' => '2025-10-28'],
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+2', 'tanggal' => '2025-10-28'],
                ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+3', 'tanggal' => '2025-10-28'],
            ],
        ];

        foreach ($petaKegiatan as $namaKegiatan => $fotoList) {
            $kegiatan = Kegiatan::where('nama', $namaKegiatan)->first();
            if (!$kegiatan) {
                continue;
            }

            foreach ($fotoList as $foto) {
                Dokumentasi::create([
                    'kegiatan_id' => $kegiatan->id,
                    'gambar'      => $foto['gambar'],
                    'nama'        => $namaKegiatan,
                    'tanggal'     => $foto['tanggal'],
                    'tahun'       => (int) substr($foto['tanggal'], 0, 4),
                ]);
            }
        }

        // Dokumentasi tambahan untuk galeri umum (tahun 2024)
        $dokumenUmum = [
            ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Dokumentasi+10', 'nama' => 'Peringatan Hari Pemuda',   'tanggal' => '2024-10-28'],
            ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Dokumentasi+11', 'nama' => 'Pelatihan Kepemimpinan',   'tanggal' => '2024-09-15'],
            ['gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Dokumentasi+12', 'nama' => 'Bakti Sosial Akhir Tahun', 'tanggal' => '2024-12-20'],
        ];

        foreach ($dokumenUmum as $dok) {
            Dokumentasi::create([
                'kegiatan_id' => null,
                'gambar'      => $dok['gambar'],
                'nama'        => $dok['nama'],
                'tanggal'     => $dok['tanggal'],
                'tahun'       => (int) substr($dok['tanggal'], 0, 4),
            ]);
        }
    }
}