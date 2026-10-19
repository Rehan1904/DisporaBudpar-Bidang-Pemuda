<?php

namespace Database\Seeders;

use App\Models\Pendaftaran;
use Illuminate\Database\Seeder;

class PendaftaranSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Aktif (belum lewat batas) — tanggal disesuaikan dengan tahun berjalan
            [
                'judul' => 'Lomba Karya Tulis Ilmiah Pemuda 2026',
                'deskripsi' => 'Lomba karya tulis ilmiah tingkat pelajar dan mahasiswa se-Kota Banjarbaru. Tema: "Peran Pemuda dalam Pembangunan Daerah".',
                'foto' => 'https://placehold.co/1200x600/0d6efd/ffffff?text=Lomba+KTI',
                'link_pendaftaran' => 'https://forms.gle/contoh-kti-2026',
                'batas_pendaftaran' => '2027-03-31',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'lokasi' => 'Aula Disporabudpar Kota Banjarbaru',
                'kategori' => 'Akademik',
                'tanggal_lomba' => '2027-04-15',
            ],
            [
                'judul' => 'Turnamen Futsal Pemuda Antar Kelurahan',
                'deskripsi' => 'Turnamen futsal antar kelurahan di Kota Banjarbaru. Gratis, kuota terbatas untuk 16 tim.',
                'foto' => 'https://placehold.co/1200x600/0d6efd/ffffff?text=Turnamen+Futsal',
                'link_pendaftaran' => 'https://forms.gle/contoh-futsal-2026',
                'batas_pendaftaran' => '2027-01-31',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'lokasi' => 'GOR Kota Banjarbaru',
                'kategori' => 'Olahraga',
                'tanggal_lomba' => '2027-02-10',
            ],
            // Ditutup (sudah lewat batas) — tetap tersimpan sebagai riwayat
            [
                'judul' => 'Lomba Poster Digital Kemerdekaan',
                'deskripsi' => 'Lomba poster digital dalam rangka HUT Kemerdekaan RI. (Sudah selesai)',
                'foto' => 'https://placehold.co/1200x600/6c757d/ffffff?text=Lomba+Poster',
                'link_pendaftaran' => 'https://forms.gle/contoh-poster-2025',
                'batas_pendaftaran' => '2025-08-10',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'lokasi' => 'Online',
                'kategori' => 'Seni',
                'tanggal_lomba' => '2025-08-17',
            ],
            [
                'judul' => 'Lomba Cerdas Cermat Pemuda',
                'deskripsi' => 'Lomba cerdas cermat antar kelompok pemuda. (Sudah selesai)',
                'foto' => 'https://placehold.co/1200x600/6c757d/ffffff?text=Cerdas+Cermat',
                'link_pendaftaran' => 'https://forms.gle/contoh-cermat-2025',
                'batas_pendaftaran' => '2025-05-01',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'lokasi' => 'Aula Disporabudpar Kota Banjarbaru',
                'kategori' => 'Akademik',
                'tanggal_lomba' => '2025-05-15',
            ],
        ];

        foreach ($data as $row) {
            Pendaftaran::create($row);
        }
    }
}