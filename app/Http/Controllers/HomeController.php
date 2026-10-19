<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Dokumentasi;
use App\Models\Kegiatan;

class HomeController extends Controller
{
    public function index()
    {
        // Statistik dihitung runtime dari database
        $statistik = [
            [
                'angka' => Anggota::where('status', 'Aktif')->count(),
                'label' => 'Anggota Aktif',
                'icon'  => 'bi-people',
            ],
            [
                'angka' => Kegiatan::count(),
                'label' => 'Kegiatan',
                'icon'  => 'bi-calendar-event',
            ],
            [
                'angka' => Dokumentasi::count(),
                'label' => 'Dokumentasi',
                'icon'  => 'bi-images',
            ],
        ];

        $anggotaPreview  = Anggota::where('status', 'Aktif')
                                  ->orderBy('id')
                                  ->limit(4)
                                  ->get();

        $kegiatanTerbaru = Kegiatan::orderByDesc('tanggal')
                                   ->limit(3)
                                   ->get();

        $dokumentasi     = Dokumentasi::orderByDesc('tanggal')
                                      ->limit(6)
                                      ->get();

        return view('public.home', compact(
            'statistik',
            'anggotaPreview',
            'kegiatanTerbaru',
            'dokumentasi'
        ));
    }
}