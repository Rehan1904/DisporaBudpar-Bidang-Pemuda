<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;

class TentangController extends Controller
{
    public function index()
    {
        // Ambil semua data pengaturan dari database
        $pengaturan = Pengaturan::pluck('value', 'key')->toArray();

        // Ambil data kontak dari database, jika belum ada pakai nilai default
        $kontak = [
            'alamat'        => $pengaturan['alamat']        ?? 'Jl. Pangeran Antasari No. 4, Banjarbaru, Kalimantan Selatan 70712',
            'telepon'       => $pengaturan['telepon']       ?? '+62 822-5415-3789',
            'wa_link'       => $pengaturan['wa_link']       ?? 'https://wa.me/6282254153789',
            'email'         => $pengaturan['email']         ?? 'galeribidangpemuda@gmail.com',
            'instagram'     => $pengaturan['instagram']     ?? '@galeri.pemuda',
            'ig_link'       => $pengaturan['ig_link']       ?? 'https://instagram.com/galeri.pemuda',
            'jam_kerja'     => $pengaturan['jam_kerja']     ?? '08.00 - 16.30 WITA',
            'kontak_person' => $pengaturan['kontak_person'] ?? 'Fauzi Mutaqin, SH',
        ];

        return view('public.tentang', compact('kontak', 'pengaturan'));
    }
}