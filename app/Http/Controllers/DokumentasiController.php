<?php

namespace App\Http\Controllers;

use App\Models\Dokumentasi;
use Illuminate\Http\Request;

class DokumentasiController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->query('tahun');
        $tahun = ($tahun !== null && $tahun !== '') ? (int) $tahun : null;

        $query = Dokumentasi::query();

        if ($tahun !== null) {
            $query->where('tahun', $tahun);
        }

        $dokumentasi = $query->orderByDesc('tanggal')->get();

        $daftarTahun = Dokumentasi::whereNotNull('tahun')
                                  ->distinct()
                                  ->orderByDesc('tahun')
                                  ->pluck('tahun');

        return view('public.dokumentasi.index', compact(
            'dokumentasi',
            'daftarTahun',
            'tahun'
        ));
    }
}