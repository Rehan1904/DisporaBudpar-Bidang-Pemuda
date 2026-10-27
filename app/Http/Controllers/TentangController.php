<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;

class TentangController extends Controller
{
    public function index()
    {
        $kontak = [
            'alamat'    => 'Jl. Pangeran Antasari No. 4, Banjarbaru, Kalimantan Selatan 70712',
            'telepon'   => '+62 822-5415-3789',
            'wa_link'   => 'https://wa.me/6282254153789',
            'email'     => 'galeribidangpemuda@gmail.com',
            'instagram' => '@galeri.pemuda',
            'ig_link'   => 'https://instagram.com/galeri.pemuda',
            'jam_kerja' => '08.00 - 16.30 WITA',
            'kontak_person' => 'Fauzi Mutaqin, SH',
        ];

        // Ambil data dari database (jika kosong, pakai teks default)
        $pengaturan = Pengaturan::pluck('value', 'key')->toArray();

        return view('public.tentang', compact('kontak', 'pengaturan'));
    }
}