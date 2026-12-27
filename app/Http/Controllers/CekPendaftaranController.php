<?php

namespace App\Http\Controllers;

use App\Models\PendaftarKegiatan;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class CekPendaftaranController extends Controller
{
    public function index()
    {
        $waRaw = trim((string) Pengaturan::where('key', 'wa_link')->value('value'));
        $waBantuanUrl = null;

        if ($waRaw !== '' && preg_match('#^https?://#i', $waRaw)) {
            $pesan = "Halo Operator Bidang Pemuda Disporabudpar Kota Banjarbaru, saya lupa kode registrasi pendaftaran saya. Mohon bantuan pengecekan data.\n\n"
                . "Nama Peserta: \n"
                . "Nama Kegiatan/Lomba: ";
            $separator = str_contains($waRaw, '?') ? '&' : '?';
            $waBantuanUrl = $waRaw . $separator . 'text=' . rawurlencode($pesan);
        }

        return view('public.cek-pendaftaran', compact('waBantuanUrl'));
    }

    /**
     * Pencarian bukti pendaftaran via POST agar nomor HP tidak tampil di URL.
     * Wajib mencocokkan kombinasi kode registrasi + nomor HP ternormalisasi.
     */
    public function cari(Request $request)
    {
        $request->merge([
            'kode_registrasi' => strtoupper(trim((string) $request->input('kode_registrasi', ''))),
            'no_hp'           => PendaftarKegiatan::normalisasiNoHp((string) $request->input('no_hp', '')),
        ]);

        $validated = $request->validate([
            'kode_registrasi' => ['required', 'string', 'max:30'],
            'no_hp'           => ['required', 'string', 'regex:/^[0-9]{8,20}$/'],
        ], [
            'kode_registrasi.required' => 'Kode registrasi wajib diisi.',
            'no_hp.required'           => 'Nomor HP wajib diisi.',
            'no_hp.regex'              => 'Format nomor HP tidak valid (8–20 digit angka).',
        ]);

        $pesanTidakCocok = 'Data pendaftaran tidak ditemukan. Pastikan kode registrasi dan nomor HP sudah sesuai.';

        $id = PendaftarKegiatan::parseIdDariKode($validated['kode_registrasi']);
        if ($id === null) {
            return redirect()
                ->route('cek-pendaftaran.index')
                ->withInput($request->only('kode_registrasi'))
                ->with('cek_error', $pesanTidakCocok);
        }

        $pendaftar = PendaftarKegiatan::with('kegiatan')
            ->where('id', $id)
            ->where('no_hp', $validated['no_hp'])
            ->first();

        if (!$pendaftar) {
            return redirect()
                ->route('cek-pendaftaran.index')
                ->withInput($request->only('kode_registrasi'))
                ->with('cek_error', $pesanTidakCocok);
        }

        // Hanya kirim atribut minimal yang diperlukan untuk bukti pendaftaran (tanpa email/HP)
        $hasil = [
            'kode'             => $pendaftar->kode_registrasi,
            'nama'             => $pendaftar->nama,
            'kegiatan'         => $pendaftar->kegiatan?->nama ?? '-',
            'tanggal_kegiatan' => $pendaftar->kegiatan?->tanggal?->translatedFormat('d F Y') ?? '-',
            'waktu_daftar'     => $pendaftar->created_at?->translatedFormat('d F Y, H:i') . ' WITA',
            'nama_tim'         => $pendaftar->nama_tim,
            'status_kehadiran' => $pendaftar->status_kehadiran,
        ];

        return redirect()
            ->route('cek-pendaftaran.index')
            ->with('cek_hasil', $hasil);
    }
}
