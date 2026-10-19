<?php

namespace App\Data;

class DummyData
{
    public static function statistik(): array
    {
        return [
            ['angka' => 18, 'label' => 'Anggota Aktif',  'icon' => 'bi-people'],
            ['angka' => 12, 'label' => 'Kegiatan',       'icon' => 'bi-calendar-event'],
            ['angka' => 24, 'label' => 'Dokumentasi',    'icon' => 'bi-images'],
        ];
    }

    public static function anggota(): array
    {
        return [
            ['id' => 1,  'nama' => 'Ahmad Fauzi',      'jabatan' => 'Ketua',              'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=AF'],
            ['id' => 2,  'nama' => 'Budi Santoso',     'jabatan' => 'Wakil Ketua',        'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=BS'],
            ['id' => 3,  'nama' => 'Citra Dewi',       'jabatan' => 'Sekretaris',         'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=CD'],
            ['id' => 4,  'nama' => 'Dedi Kurniawan',   'jabatan' => 'Bendahara',          'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=DK'],
            ['id' => 5,  'nama' => 'Eka Putri',        'jabatan' => 'Koordinator Acara',  'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=EP'],
            ['id' => 6,  'nama' => 'Fajar Ramadhan',   'jabatan' => 'Anggota',            'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=FR'],
            ['id' => 7,  'nama' => 'Gita Sari',        'jabatan' => 'Anggota',            'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=GS'],
            ['id' => 8,  'nama' => 'Hendra Wijaya',    'jabatan' => 'Anggota',            'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=HW'],
            ['id' => 9,  'nama' => 'Indah Permata',    'jabatan' => 'Anggota',            'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=IP'],
            ['id' => 10, 'nama' => 'Joko Prasetyo',    'jabatan' => 'Anggota',            'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=JP'],
        ];
    }

    public static function kegiatan(): array
    {
        return [
            [
                'id' => 1,
                'nama' => 'Pelatihan Kewirausahaan Pemuda',
                'tanggal' => '2025-02-10',
                'lokasi' => 'Aula Disporabudpar Kota Banjarbaru',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'peserta' => 30,
                'deskripsi' => 'Pelatihan untuk meningkatkan jiwa kewirausahaan pemuda Kota Banjarbaru.',
                'deskripsi_lengkap' => 'Kegiatan ini merupakan pelatihan yang ditujukan bagi pemuda Kota Banjarbaru untuk mengembangkan jiwa kewirausahaan. Peserta mendapatkan materi mengenai dasar-dasar bisnis, penyusunan rencana usaha, serta strategi pemasaran sederhana. Narasumber berasal dari praktisi UMKM dan akademisi.',
                'gambar' => 'https://placehold.co/1200x600/1e3a8a/ffffff?text=Pelatihan+Kewirausahaan',
                'dokumentasi' => [
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+1',
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+2',
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+3',
                ],
            ],
            [
                'id' => 2,
                'nama' => 'Bakti Sosial Pemuda',
                'tanggal' => '2025-02-15',
                'lokasi' => 'Kelurahan Landasan Ulin',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'peserta' => 25,
                'deskripsi' => 'Kegiatan bakti sosial bersama kelompok pemuda binaan.',
                'deskripsi_lengkap' => 'Bakti sosial dilaksanakan bersama kelompok pemuda binaan Bidang Pemuda. Kegiatan ini meliputi pembagian sembako, kerja bakti lingkungan, dan penyuluhan kebersihan kepada warga sekitar. Kegiatan bertujuan menumbuhkan kepedulian sosial pemuda terhadap masyarakat.',
                'gambar' => 'https://placehold.co/1200x600/1e3a8a/ffffff?text=Bakti+Sosial',
                'dokumentasi' => [
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+1',
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+2',
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+3',
                ],
            ],
            [
                'id' => 3,
                'nama' => 'Lomba Futsal Pemuda',
                'tanggal' => '2025-02-20',
                'lokasi' => 'GOR Kota Banjarbaru',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'peserta' => 40,
                'deskripsi' => 'Turnamen futsal antar anggota kelompok pemuda binaan.',
                'deskripsi_lengkap' => 'Turnamen futsal diselenggarakan sebagai sarana mempererat kebersamaan antar anggota kelompok pemuda binaan Bidang Pemuda. Kegiatan diikuti beberapa tim yang berasal dari anggota kelompok. Selain sebagai ajang olahraga, kegiatan ini juga menjadi wadah silaturahmi.',
                'gambar' => 'https://placehold.co/1200x600/1e3a8a/ffffff?text=Lomba+Futsal',
                'dokumentasi' => [
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+1',
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+2',
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+3',
                ],
            ],
            [
                'id' => 4,
                'nama' => 'Rapat Koordinasi Kelompok Pemuda',
                'tanggal' => '2025-02-22',
                'lokasi' => 'Ruang Rapat Disporabudpar Kota Banjarbaru',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'peserta' => 15,
                'deskripsi' => 'Rapat koordinasi internal untuk menyusun program kegiatan berikutnya.',
                'deskripsi_lengkap' => 'Rapat koordinasi diikuti oleh pengurus dan perwakilan anggota kelompok pemuda binaan. Agenda rapat meliputi evaluasi kegiatan sebelumnya dan penyusunan rencana program kegiatan pada periode berikutnya.',
                'gambar' => 'https://placehold.co/1200x600/1e3a8a/ffffff?text=Rapat+Koordinasi',
                'dokumentasi' => [
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+1',
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+2',
                ],
            ],
            [
                'id' => 5,
                'nama' => 'Workshop Kepemimpinan Pemuda',
                'tanggal' => '2025-03-05',
                'lokasi' => 'Aula Disporabudpar Kota Banjarbaru',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'peserta' => 28,
                'deskripsi' => 'Workshop peningkatan kapasitas kepemimpinan bagi pemuda.',
                'deskripsi_lengkap' => 'Workshop kepemimpinan diselenggarakan untuk membekali pemuda dengan kemampuan memimpin, berorganisasi, dan berkomunikasi. Materi disampaikan oleh fasilitator dari kalangan praktisi kepemudaan.',
                'gambar' => 'https://placehold.co/1200x600/1e3a8a/ffffff?text=Workshop+Kepemimpinan',
                'dokumentasi' => [
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+1',
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+2',
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+3',
                ],
            ],
            [
                'id' => 6,
                'nama' => 'Peringatan Hari Sumpah Pemuda',
                'tanggal' => '2025-10-28',
                'lokasi' => 'Lapangan Murjani Kota Banjarbaru',
                'penyelenggara' => 'Bidang Pemuda Disporabudpar',
                'peserta' => 100,
                'deskripsi' => 'Upacara dan rangkaian kegiatan peringatan Hari Sumpah Pemuda.',
                'deskripsi_lengkap' => 'Peringatan Hari Sumpah Pemuda dilaksanakan sebagai bentuk refleksi semangat persatuan pemuda. Rangkaian kegiatan meliputi upacara bendera, pembacaan teks Sumpah Pemuda, serta penampilan seni dari kelompok pemuda binaan.',
                'gambar' => 'https://placehold.co/1200x600/1e3a8a/ffffff?text=Hari+Sumpah+Pemuda',
                'dokumentasi' => [
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+1',
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+2',
                    'https://placehold.co/600x400/1e3a8a/ffffff?text=Foto+3',
                ],
            ],
        ];
    }

    public static function dokumentasi(): array
    {
        return [
            ['id' => 1,  'gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Dokumentasi+1',  'nama' => 'Pelatihan Kewirausahaan',    'tanggal' => '10 Februari 2025', 'tahun' => 2025],
            ['id' => 2,  'gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Dokumentasi+2',  'nama' => 'Pelatihan Kewirausahaan',    'tanggal' => '10 Februari 2025', 'tahun' => 2025],
            ['id' => 3,  'gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Dokumentasi+3',  'nama' => 'Bakti Sosial',               'tanggal' => '15 Februari 2025', 'tahun' => 2025],
            ['id' => 4,  'gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Dokumentasi+4',  'nama' => 'Bakti Sosial',               'tanggal' => '15 Februari 2025', 'tahun' => 2025],
            ['id' => 5,  'gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Dokumentasi+5',  'nama' => 'Lomba Futsal Pemuda',        'tanggal' => '20 Februari 2025', 'tahun' => 2025],
            ['id' => 6,  'gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Dokumentasi+6',  'nama' => 'Lomba Futsal Pemuda',        'tanggal' => '20 Februari 2025', 'tahun' => 2025],
            ['id' => 7,  'gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Dokumentasi+7',  'nama' => 'Rapat Koordinasi',           'tanggal' => '22 Februari 2025', 'tahun' => 2025],
            ['id' => 8,  'gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Dokumentasi+8',  'nama' => 'Workshop Kepemimpinan',      'tanggal' => '05 Maret 2025',    'tahun' => 2025],
            ['id' => 9,  'gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Dokumentasi+9',  'nama' => 'Workshop Kepemimpinan',      'tanggal' => '05 Maret 2025',    'tahun' => 2025],
            ['id' => 10, 'gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Dokumentasi+10', 'nama' => 'Peringatan Hari Pemuda',     'tanggal' => '28 Oktober 2024',  'tahun' => 2024],
            ['id' => 11, 'gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Dokumentasi+11', 'nama' => 'Pelatihan Kepemimpinan',     'tanggal' => '15 September 2024','tahun' => 2024],
            ['id' => 12, 'gambar' => 'https://placehold.co/600x400/1e3a8a/ffffff?text=Dokumentasi+12', 'nama' => 'Bakti Sosial Akhir Tahun',   'tanggal' => '20 Desember 2024', 'tahun' => 2024],
        ];
    }

    /**
     * Ambil daftar tahun unik dari data dokumentasi (descending).
     */
    public static function tahunDokumentasi(): array
    {
        $tahun = array_unique(array_column(self::dokumentasi(), 'tahun'));
        rsort($tahun);
        return $tahun;
    }

    /**
     * Cari kegiatan berdasarkan ID. Mengembalikan array atau null.
     */
    public static function findKegiatan(int $id): ?array
    {
        foreach (self::kegiatan() as $k) {
            if ($k['id'] === $id) {
                return $k;
            }
        }
        return null;
    }
}