<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;

class LaporanController extends Controller
{
    /**
     * Halaman hub (daftar pilihan) 5 modul laporan admin.
     */
    public function index()
    {
        $daftarLaporan = [
            [
                'nomor'     => 1,
                'judul'     => 'Laporan Data Anggota',
                'deskripsi' => 'Rekap total anggota, komposisi status aktif/tidak aktif, rekap jabatan, serta daftar anggota terkini.',
                'icon'      => 'bi-people',
                'warna'     => 'primary',
                'route'     => null,
            ],
            [
                'nomor'     => 2,
                'judul'     => 'Laporan Kegiatan',
                'deskripsi' => 'Rekap jumlah kegiatan, daftar berdasarkan tahun dan periode tanggal, serta peserta tercatat (input manual).',
                'icon'      => 'bi-calendar-event',
                'warna'     => 'info',
                'route'     => null,
            ],
            [
                'nomor'     => 3,
                'judul'     => 'Laporan Dokumentasi',
                'deskripsi' => 'Rekap jumlah dokumentasi foto, pengelompokan berdasarkan tahun dan kegiatan terkait maupun galeri umum.',
                'icon'      => 'bi-images',
                'warna'     => 'success',
                'route'     => null,
            ],
            [
                'nomor'     => 4,
                'judul'     => 'Laporan Informasi Pendaftaran',
                'deskripsi' => 'Rekap informasi/tautan pendaftaran lomba yang dipublikasikan beserta status dibuka/ditutup per tanggal cetak.',
                'icon'      => 'bi-clipboard-check',
                'warna'     => 'warning',
                'route'     => null,
            ],
            [
                'nomor'     => 5,
                'judul'     => 'Laporan Rekapitulasi Tahunan',
                'deskripsi' => 'Ringkasan lintas entitas per tahun terpilih dengan pemisahan antara data kondisi terkini dan data historis.',
                'icon'      => 'bi-file-earmark-bar-graph',
                'warna'     => 'secondary',
                'route'     => null,
            ],
        ];

        return view('admin.laporan.index', compact('daftarLaporan'));
    }

    /**
     * Data kop resmi instansi yang diambil dari tabel pengaturan.
     */
    protected function dataKop(): array
    {
        $pengaturan = Pengaturan::whereIn('key', [
            'logo',
            'alamat',
            'telepon',
            'email',
        ])->pluck('value', 'key')->toArray();

        return [
            'logo'    => $pengaturan['logo'] ?? null,
            'alamat'  => $pengaturan['alamat'] ?? null,
            'telepon' => $pengaturan['telepon'] ?? null,
            'email'   => $pengaturan['email'] ?? null,
        ];
    }
}
