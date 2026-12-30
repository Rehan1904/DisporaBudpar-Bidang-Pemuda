<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Dokumentasi;
use App\Models\Kegiatan;
use App\Models\PendaftarKegiatan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPendaftar      = PendaftarKegiatan::count();
        $totalHadir          = PendaftarKegiatan::hadir()->count();
        $totalTidakHadir     = PendaftarKegiatan::tidakHadir()->count();
        $totalBelumDicatat   = PendaftarKegiatan::belumDicatat()->count();
        $kegiatanDibuka      = Kegiatan::pendaftaranDibuka()->count();

        $statistik = [
            [
                'label'  => 'Pendaftaran Dibuka',
                'jumlah' => $kegiatanDibuka,
                'icon'   => 'bi-unlock',
                'warna'  => 'success',
                'url'    => route('admin.kegiatan.index', ['status_pendaftaran' => 'dibuka']),
            ],
            [
                'label'  => 'Total Pendaftar',
                'jumlah' => $totalPendaftar,
                'icon'   => 'bi-person-plus',
                'warna'  => 'primary',
                'url'    => route('admin.pendaftaran.index'),
            ],
            [
                'label'  => 'Total Kegiatan',
                'jumlah' => Kegiatan::count(),
                'icon'   => 'bi-calendar-event',
                'warna'  => 'info',
                'url'    => route('admin.kegiatan.index'),
            ],
            [
                'label'  => 'Jumlah Dokumentasi',
                'jumlah' => Dokumentasi::count(),
                'icon'   => 'bi-images',
                'warna'  => 'secondary',
                'url'    => route('admin.dokumentasi.index'),
            ],
        ];

        $perbandinganPendaftar = Kegiatan::withCount([
            'pendaftar',
            'dokumentasi',
            'pendaftar as jumlah_hadir' => fn ($q) => $q->where('status_kehadiran', PendaftarKegiatan::STATUS_HADIR),
        ])
            ->orderByDesc('pendaftar_count')
            ->orderByDesc('tanggal')
            ->limit(8)
            ->get()
            ->map(function ($k) use ($totalPendaftar) {
                $k->proporsi_pendaftar = $totalPendaftar > 0
                    ? round(($k->pendaftar_count / $totalPendaftar) * 100, 1)
                    : 0;
                return $k;
            });

        $kegiatanTerbanyak = $perbandinganPendaftar->firstWhere('pendaftar_count', '>', 0);

        $kegiatanTerbaru = Kegiatan::withCount(['pendaftar', 'dokumentasi'])
            ->orderByDesc('tanggal')
            ->limit(5)
            ->get();

        $anggotaTerbaru = Anggota::orderByDesc('created_at')->limit(5)->get();

        return view('admin.dashboard', compact(
            'statistik',
            'totalPendaftar',
            'totalHadir',
            'totalTidakHadir',
            'totalBelumDicatat',
            'kegiatanDibuka',
            'kegiatanTerbanyak',
            'perbandinganPendaftar',
            'kegiatanTerbaru',
            'anggotaTerbaru'
        ));
    }
}