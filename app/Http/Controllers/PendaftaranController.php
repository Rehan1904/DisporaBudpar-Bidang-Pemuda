<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('status', 'semua'); // semua | dibuka | ditutup

        // Hitung untuk badge filter
        $jumlahDibuka  = Pendaftaran::dibuka()->count();
        $jumlahDitutup = Pendaftaran::ditutup()->count();

        // Urutkan: dibuka dulu (batas terdekat), lalu ditutup (batas terbaru)
        $dibuka = ($filter === 'ditutup')
            ? collect()
            : Pendaftaran::dibuka()->orderBy('batas_pendaftaran')->get();

        $ditutup = ($filter === 'dibuka')
            ? collect()
            : Pendaftaran::ditutup()->orderByDesc('batas_pendaftaran')->get();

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
        $pendaftaran = Pendaftaran::findOrFail($id);

        // Rekomendasi: 3 pendaftaran lain, dahulukan yang masih dibuka (batas terdekat)
        $dibuka = Pendaftaran::dibuka()
                             ->where('id', '!=', $pendaftaran->id)
                             ->orderBy('batas_pendaftaran')
                             ->limit(3)
                             ->get();

        $sisa = 3 - $dibuka->count();

        $ditutup = $sisa > 0
            ? Pendaftaran::ditutup()
                         ->where('id', '!=', $pendaftaran->id)
                         ->orderByDesc('batas_pendaftaran')
                         ->limit($sisa)
                         ->get()
            : collect();

        $lainnya = $dibuka->concat($ditutup);

        return view('public.pendaftaran.show', compact('pendaftaran', 'lainnya'));
    }
}