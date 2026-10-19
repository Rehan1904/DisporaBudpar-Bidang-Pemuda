<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Dokumentasi;
use App\Models\Kegiatan;
use App\Models\Pendaftaran;

class DashboardController extends Controller
{
    public function index()
    {
        $statistik = [
            [
                'label' => 'Anggota',
                'jumlah' => Anggota::count(),
                'icon'  => 'bi-people',
                'warna' => 'primary',
                'url'   => url('/admin/anggota'),
            ],
            [
                'label' => 'Kegiatan',
                'jumlah' => Kegiatan::count(),
                'icon'  => 'bi-calendar-event',
                'warna' => 'info',
                'url'   => url('/admin/kegiatan'),
            ],
            [
                'label' => 'Dokumentasi',
                'jumlah' => Dokumentasi::count(),
                'icon'  => 'bi-images',
                'warna' => 'success',
                'url'   => url('/admin/dokumentasi'),
            ],
            [
                'label' => 'Pendaftaran',
                'jumlah' => Pendaftaran::count(),
                'icon'  => 'bi-clipboard-check',
                'warna' => 'warning',
                'url'   => url('/admin/pendaftaran'),
            ],
        ];

        $pendaftaranDibuka  = Pendaftaran::dibuka()->count();
        $pendaftaranDitutup = Pendaftaran::ditutup()->count();

        $kegiatanTerbaru = Kegiatan::orderByDesc('tanggal')->limit(5)->get();
        $anggotaTerbaru  = Anggota::orderByDesc('created_at')->limit(5)->get();

        return view('admin.dashboard', compact(
            'statistik',
            'pendaftaranDibuka',
            'pendaftaranDitutup',
            'kegiatanTerbaru',
            'anggotaTerbaru'
        ));
    }
}