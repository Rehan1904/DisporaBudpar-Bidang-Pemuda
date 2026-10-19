<?php

namespace App\Http\Controllers;

class TentangController extends Controller
{
    public function index()
    {
        // Informasi kontak & alamat sengaja dipisah agar mudah diganti saat data resmi sudah tersedia.
        $kontak = [
            'alamat'   => '[Alamat kantor Disporabudpar Kota Banjarbaru — akan diisi]',
            'telepon'  => '[Nomor telepon — akan diisi]',
            'email'    => '[Email resmi — akan diisi]',
            'jam_kerja'=> '[Jam kerja layanan — akan diisi]',
        ];

        return view('public.tentang', compact('kontak'));
    }
}