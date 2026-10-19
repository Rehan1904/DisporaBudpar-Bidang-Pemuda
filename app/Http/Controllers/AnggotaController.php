<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $query = Anggota::query();

        if ($search !== '') {
            $query->where('nama', 'like', '%' . $search . '%');
        }

        $anggota = $query->orderBy('id')->get();

        return view('public.anggota.index', compact('anggota', 'search'));
    }
}