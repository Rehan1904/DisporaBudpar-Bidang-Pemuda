<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $query = Kegiatan::query();

        if ($search !== '') {
            $query->where('nama', 'like', '%' . $search . '%');
        }

        $kegiatan = $query->orderByDesc('tanggal')->get();

        return view('public.kegiatan.index', compact('kegiatan', 'search'));
    }

    public function show($id)
    {
        $kegiatan = Kegiatan::with('dokumentasi')->findOrFail($id);

        $lainnya = Kegiatan::where('id', '!=', $kegiatan->id)
                           ->orderByDesc('tanggal')
                           ->limit(3)
                           ->get();

        return view('public.kegiatan.show', compact('kegiatan', 'lainnya'));
    }
}