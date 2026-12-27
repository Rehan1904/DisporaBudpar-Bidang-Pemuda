<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\PendaftarKegiatan;
use Illuminate\Database\QueryException;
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
        $kegiatan = Kegiatan::with('dokumentasi')
            ->withCount('pendaftar')
            ->findOrFail($id);

        $lainnya = Kegiatan::where('id', '!=', $kegiatan->id)
                           ->orderByDesc('tanggal')
                           ->limit(3)
                           ->get();

        return view('public.kegiatan.show', compact('kegiatan', 'lainnya'));
    }

    public function showDaftar($id)
    {
        $kegiatan = Kegiatan::withCount('pendaftar')->findOrFail($id);

        return view('public.kegiatan.daftar', compact('kegiatan'));
    }

    public function storeDaftar(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        // Honeypot anti-spam: jika terisi, tolak secara tenang
        if (filled($request->input('website'))) {
            return back()
                ->withInput($request->except('website'))
                ->with('error', 'Permintaan tidak dapat diproses. Silakan coba kembali.');
        }

        if (!$kegiatan->is_pendaftaran_dibuka) {
            return back()
                ->withInput($request->except('website'))
                ->with('error', 'Maaf, pendaftaran untuk kegiatan ini sedang tidak dibuka atau telah melewati batas waktu.');
        }

        // Normalisasi input sebelum validasi agar pencegahan duplikasi akurat
        $namaClean = trim((string) preg_replace('/\s+/', ' ', (string) $request->input('nama', '')));
        $emailClean = mb_strtolower(trim((string) $request->input('email', '')));
        $hpDigits = PendaftarKegiatan::normalisasiNoHp((string) $request->input('no_hp', ''));
        $namaTimClean = trim((string) preg_replace('/\s+/', ' ', (string) $request->input('nama_tim', '')));
        $instansiClean = trim((string) $request->input('asal_instansi', ''));
        $catatanClean = trim((string) $request->input('catatan', ''));

        $request->merge([
            'nama'          => $namaClean,
            'email'         => $emailClean,
            'no_hp'         => $hpDigits,
            'nama_tim'      => $namaTimClean !== '' ? $namaTimClean : null,
            'asal_instansi' => $instansiClean !== '' ? $instansiClean : null,
            'catatan'       => $catatanClean !== '' ? $catatanClean : null,
        ]);

        $validated = $request->validate([
            'nama'             => ['required', 'string', 'max:255'],
            'email'            => ['required', 'email', 'max:255'],
            'no_hp'            => ['required', 'string', 'regex:/^[0-9]{8,20}$/'],
            'nama_tim'         => ['nullable', 'string', 'max:255'],
            'asal_instansi'    => ['nullable', 'string', 'max:255'],
            'catatan'          => ['nullable', 'string', 'max:1000'],
            'persetujuan_data' => ['accepted'],
        ], [
            'nama.required'             => 'Nama lengkap wajib diisi.',
            'nama.max'                  => 'Nama lengkap maksimal 255 karakter.',
            'email.required'            => 'Email aktif wajib diisi.',
            'email.email'               => 'Format email tidak valid.',
            'no_hp.required'            => 'Nomor HP / WhatsApp wajib diisi.',
            'no_hp.regex'               => 'Nomor HP hanya boleh berisi angka (8–20 digit).',
            'nama_tim.max'              => 'Nama tim maksimal 255 karakter.',
            'asal_instansi.max'         => 'Asal instansi/sekolah/komunitas maksimal 255 karakter.',
            'catatan.max'               => 'Catatan maksimal 1000 karakter.',
            'persetujuan_data.accepted' => 'Anda harus menyetujui pernyataan penggunaan data pendaftaran.',
        ]);

        $sudahTerdaftar = PendaftarKegiatan::where('kegiatan_id', $kegiatan->id)
            ->whereRaw('LOWER(nama) = ?', [mb_strtolower($validated['nama'])])
            ->where('no_hp', $validated['no_hp'])
            ->exists();

        if ($sudahTerdaftar) {
            return back()
                ->withInput($request->except('website'))
                ->withErrors([
                    'nama' => 'Peserta dengan nama dan nomor HP tersebut sudah terdaftar pada kegiatan ini.',
                ]);
        }

        try {
            $pendaftar = $kegiatan->pendaftar()->create([
                'nama'             => $validated['nama'],
                'email'            => $validated['email'],
                'no_hp'            => $validated['no_hp'],
                'nama_tim'         => $validated['nama_tim'],
                'asal_instansi'    => $validated['asal_instansi'],
                'catatan'          => $validated['catatan'],
                'status_kehadiran' => PendaftarKegiatan::STATUS_BELUM_DICATAT,
            ]);
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return back()
                    ->withInput($request->except('website'))
                    ->withErrors([
                        'nama' => 'Peserta dengan nama dan nomor HP tersebut sudah terdaftar pada kegiatan ini.',
                    ]);
            }
            throw $e;
        }

        $anggotaTimSesi = [];
        if (filled($pendaftar->nama_tim)) {
            $sesiKey = 'registrasi_tim_' . $kegiatan->id . '_' . md5(mb_strtolower($pendaftar->nama_tim));
            $anggotaTimSesi = (array) $request->session()->get($sesiKey, []);
            $anggotaTimSesi[] = [
                'kode'  => $pendaftar->kode_registrasi,
                'nama'  => $pendaftar->nama,
                'waktu' => $pendaftar->created_at?->translatedFormat('d F Y, H:i') . ' WITA',
            ];
            $request->session()->put($sesiKey, $anggotaTimSesi);
        }

        return redirect()
            ->route('kegiatan.daftar', $kegiatan->id)
            ->with('registrasi_berhasil', [
                'kode'         => $pendaftar->kode_registrasi,
                'nama'         => $pendaftar->nama,
                'kegiatan'     => $kegiatan->nama,
                'tipe'         => filled($pendaftar->nama_tim) ? 'Beregu' : 'Individu',
                'nama_tim'     => $pendaftar->nama_tim,
                'waktu'        => $pendaftar->created_at?->translatedFormat('d F Y, H:i') . ' WITA',
                'anggota_tim'  => $anggotaTimSesi,
            ]);
    }
}