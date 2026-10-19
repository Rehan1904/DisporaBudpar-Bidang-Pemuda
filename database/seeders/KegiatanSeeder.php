<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use Illuminate\Database\Seeder;

class KegiatanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Pelatihan Kewirausahaan Pemuda',
                'tanggal' => '2025-02-10',
                'lokasi' => 'Aula Disporabudpar Kota Banjarbaru',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'peserta' => 30,
                'deskripsi' => 'Pelatihan untuk meningkatkan jiwa kewirausahaan pemuda Kota Banjarbaru.',
                'deskripsi_lengkap' => 'Kegiatan ini merupakan pelatihan yang ditujukan bagi pemuda Kota Banjarbaru untuk mengembangkan jiwa kewirausahaan. Peserta mendapatkan materi mengenai dasar-dasar bisnis, penyusunan rencana usaha, serta strategi pemasaran sederhana. Narasumber berasal dari praktisi UMKM dan akademisi.',
                'gambar' => 'https://placehold.co/1200x600/1e3a8a/ffffff?text=Pelatihan+Kewirausahaan',
            ],
            [
                'nama' => 'Bakti Sosial Pemuda',
                'tanggal' => '2025-02-15',
                'lokasi' => 'Kelurahan Landasan Ulin',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'peserta' => 25,
                'deskripsi' => 'Kegiatan bakti sosial bersama kelompok pemuda binaan.',
                'deskripsi_lengkap' => 'Bakti sosial dilaksanakan bersama kelompok pemuda binaan Bidang Pemuda. Kegiatan ini meliputi pembagian sembako, kerja bakti lingkungan, dan penyuluhan kebersihan kepada warga sekitar. Kegiatan bertujuan menumbuhkan kepedulian sosial pemuda terhadap masyarakat.',
                'gambar' => 'https://placehold.co/1200x600/1e3a8a/ffffff?text=Bakti+Sosial',
            ],
            [
                'nama' => 'Lomba Futsal Pemuda',
                'tanggal' => '2025-02-20',
                'lokasi' => 'GOR Kota Banjarbaru',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'peserta' => 40,
                'deskripsi' => 'Turnamen futsal antar anggota kelompok pemuda binaan.',
                'deskripsi_lengkap' => 'Turnamen futsal diselenggarakan sebagai sarana mempererat kebersamaan antar anggota kelompok pemuda binaan Bidang Pemuda. Kegiatan diikuti beberapa tim yang berasal dari anggota kelompok. Selain sebagai ajang olahraga, kegiatan ini juga menjadi wadah silaturahmi.',
                'gambar' => 'https://placehold.co/1200x600/1e3a8a/ffffff?text=Lomba+Futsal',
            ],
            [
                'nama' => 'Rapat Koordinasi Kelompok Pemuda',
                'tanggal' => '2025-02-22',
                'lokasi' => 'Ruang Rapat Disporabudpar Kota Banjarbaru',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'peserta' => 15,
                'deskripsi' => 'Rapat koordinasi internal untuk menyusun program kegiatan berikutnya.',
                'deskripsi_lengkap' => 'Rapat koordinasi diikuti oleh pengurus dan perwakilan anggota kelompok pemuda binaan. Agenda rapat meliputi evaluasi kegiatan sebelumnya dan penyusunan rencana program kegiatan pada periode berikutnya.',
                'gambar' => 'https://placehold.co/1200x600/1e3a8a/ffffff?text=Rapat+Koordinasi',
            ],
            [
                'nama' => 'Workshop Kepemimpinan Pemuda',
                'tanggal' => '2025-03-05',
                'lokasi' => 'Aula Disporabudpar Kota Banjarbaru',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'peserta' => 28,
                'deskripsi' => 'Workshop peningkatan kapasitas kepemimpinan bagi pemuda.',
                'deskripsi_lengkap' => 'Workshop kepemimpinan diselenggarakan untuk membekali pemuda dengan kemampuan memimpin, berorganisasi, dan berkomunikasi. Materi disampaikan oleh fasilitator dari kalangan praktisi kepemudaan.',
                'gambar' => 'https://placehold.co/1200x600/1e3a8a/ffffff?text=Workshop+Kepemimpinan',
            ],
            [
                'nama' => 'Peringatan Hari Sumpah Pemuda',
                'tanggal' => '2025-10-28',
                'lokasi' => 'Lapangan Murjani Kota Banjarbaru',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'peserta' => 100,
                'deskripsi' => 'Upacara dan rangkaian kegiatan peringatan Hari Sumpah Pemuda.',
                'deskripsi_lengkap' => 'Peringatan Hari Sumpah Pemuda dilaksanakan sebagai bentuk refleksi semangat persatuan pemuda. Rangkaian kegiatan meliputi upacara bendera, pembacaan teks Sumpah Pemuda, serta penampilan seni dari kelompok pemuda binaan.',
                'gambar' => 'https://placehold.co/1200x600/1e3a8a/ffffff?text=Hari+Sumpah+Pemuda',
            ],
        ];

        foreach ($data as $row) {
            Kegiatan::create($row);
        }
    }
}