<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Dokumentasi;
use App\Models\Kegiatan;

class HomeController extends Controller
{
    public function index()
    {
        // Prioritas utama: kegiatan yang sedang membuka pendaftaran & kegiatan akan datang
        $kegiatanDibuka = Kegiatan::pendaftaranDibuka()
            ->orderBy('batas_pendaftaran')
            ->limit(6)
            ->get();

        $kegiatanAkanDatang = Kegiatan::whereDate('tanggal', '>=', now()->toDateString())
            ->whereNotIn('id', $kegiatanDibuka->pluck('id'))
            ->orderBy('tanggal')
            ->limit(3)
            ->get();

        $kegiatanTerbaru = Kegiatan::orderByDesc('tanggal')
            ->limit(3)
            ->get();

        // Statistik dihitung runtime dari database
        $statistik = [
            [
                'angka' => Kegiatan::pendaftaranDibuka()->count(),
                'label' => 'Pendaftaran Dibuka',
                'icon'  => 'bi-clipboard-check',
            ],
            [
                'angka' => Kegiatan::count(),
                'label' => 'Total Kegiatan',
                'icon'  => 'bi-calendar-event',
            ],
            [
                'angka' => Dokumentasi::count(),
                'label' => 'Dokumentasi',
                'icon'  => 'bi-images',
            ],
            [
                'angka' => Anggota::where('status', 'Aktif')->count(),
                'label' => 'Anggota Aktif',
                'icon'  => 'bi-people',
            ],
        ];

        $anggotaPreview = Anggota::where('status', 'Aktif')
            ->orderBy('id')
            ->limit(4)
            ->get();

        $dokumentasi = Dokumentasi::orderByDesc('tanggal')
            ->limit(6)
            ->get();

        return view('public.home', compact(
            'statistik',
            'kegiatanDibuka',
            'kegiatanAkanDatang',
            'kegiatanTerbaru',
            'anggotaPreview',
            'dokumentasi'
        ));
    }
}