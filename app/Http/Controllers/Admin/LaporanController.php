<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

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
                'route'     => route('admin.laporan.anggota'),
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
     * Laporan 1 — Data Anggota (kondisi terkini).
     */
    public function anggota(Request $request)
    {
        $statusRaw = trim((string) $request->query('status', ''));
        $status = in_array($statusRaw, ['Aktif', 'Tidak Aktif'], true) ? $statusRaw : null;

        $jabatanRaw = trim((string) $request->query('jabatan', ''));
        $jabatan = $jabatanRaw !== '' ? $jabatanRaw : null;

        $daftarJabatan = Anggota::whereNotNull('jabatan')
            ->where('jabatan', '!=', '')
            ->distinct()
            ->orderBy('jabatan')
            ->pluck('jabatan');

        $adaJabatanKosong = Anggota::where(function ($q) {
            $q->whereNull('jabatan')->orWhere('jabatan', '');
        })->exists();

        $query = Anggota::query();

        if ($status !== null) {
            $query->where('status', $status);
        }

        if ($jabatan === '__kosong__') {
            $query->where(function ($q) {
                $q->whereNull('jabatan')->orWhere('jabatan', '');
            });
        } elseif ($jabatan !== null) {
            $query->where('jabatan', $jabatan);
        }

        $anggota = $query->orderBy('status')->orderBy('nama')->get();

        // Seluruh statistik dihitung dari hasil filter agar konsisten dengan tabel
        $total = $anggota->count();
        $aktif = $anggota->where('status', 'Aktif')->count();
        $tidakAktif = $anggota->where('status', 'Tidak Aktif')->count();

        $rekapJabatan = $anggota
            ->groupBy(fn ($a) => filled($a->jabatan) ? $a->jabatan : 'Belum Diisi')
            ->sortKeys()
            ->map(fn ($items, $namaJabatan) => [
                'jabatan'     => $namaJabatan,
                'aktif'       => $items->where('status', 'Aktif')->count(),
                'tidak_aktif' => $items->where('status', 'Tidak Aktif')->count(),
                'total'       => $items->count(),
            ])
            ->values();

        $bagianFilter = [];
        if ($status !== null) {
            $bagianFilter[] = 'Status: ' . $status;
        }
        if ($jabatan === '__kosong__') {
            $bagianFilter[] = 'Jabatan: Belum Diisi';
        } elseif ($jabatan !== null) {
            $bagianFilter[] = 'Jabatan: ' . $jabatan;
        }
        $filterAktif = !empty($bagianFilter) ? implode(' | ', $bagianFilter) : 'Semua Data';

        $kop = $this->dataKop();

        return view('admin.laporan.anggota', compact(
            'kop',
            'anggota',
            'status',
            'jabatan',
            'daftarJabatan',
            'adaJabatanKosong',
            'total',
            'aktif',
            'tidakAktif',
            'rekapJabatan',
            'filterAktif'
        ));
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
