<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    /**
     * Daftar kegiatan/lomba yang mengaktifkan pendaftaran internal di website.
     * Tabel legacy `pendaftaran` tidak lagi digunakan sebagai sumber pendaftaran baru.
     */
    public function index(Request $request)
    {
        $filter = $request->query('status', 'semua'); // semua | dibuka | ditutup

        $jumlahDibuka  = Kegiatan::pendaftaranDibuka()->count();
        $jumlahDitutup = Kegiatan::pendaftaranDitutup()->count();

        $dibuka = ($filter === 'ditutup')
            ? collect()
            : Kegiatan::pendaftaranDibuka()
                ->orderBy('batas_pendaftaran')
                ->get();

        $ditutup = ($filter === 'dibuka')
            ? collect()
            : Kegiatan::pendaftaranDitutup()
                ->orderByRaw('batas_pendaftaran IS NULL')
                ->orderByDesc('batas_pendaftaran')
                ->get();

        $pendaftaran = $dibuka->concat($ditutup);

        return view('public.pendaftaran.index', compact(
            'pendaftaran',
            'filter',
            'jumlahDibuka',
            'jumlahDitutup'
        ));
    }

    public function show($id)
    {
        $kegiatan = Kegiatan::pendaftaranAktif()->findOrFail($id);

        return redirect()->route('kegiatan.show', $kegiatan->id);
    }
}