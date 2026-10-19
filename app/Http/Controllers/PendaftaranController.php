<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('status', 'semua'); // semua | dibuka | ditutup

        $semua = Pendaftaran::all();

        // Hitung untuk badge filter
        $jumlahDibuka  = $semua->filter(fn($p) => $p->is_dibuka)->count();
        $jumlahDitutup = $semua->count() - $jumlahDibuka;

        // Terapkan filter
        if ($filter === 'dibuka') {
            $semua = $semua->filter(fn($p) => $p->is_dibuka);
        } elseif ($filter === 'ditutup') {
            $semua = $semua->filter(fn($p) => !$p->is_dibuka);
        }

        // Urutkan: dibuka dulu (batas terdekat), lalu ditutup (batas terbaru)
        $dibuka  = $semua->filter(fn($p) => $p->is_dibuka)
                         ->sortBy('batas_pendaftaran')
                         ->values();
        $ditutup = $semua->filter(fn($p) => !$p->is_dibuka)
                         ->sortByDesc('batas_pendaftaran')
                         ->values();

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

        // Rekomendasi: 3 pendaftaran lain, dahulukan yang masih dibuka
        $lainnya = Pendaftaran::where('id', '!=', $pendaftaran->id)
                              ->orderByDesc('batas_pendaftaran')
                              ->limit(3)
                              ->get();

        return view('public.pendaftaran.show', compact('pendaftaran', 'lainnya'));
    }
}