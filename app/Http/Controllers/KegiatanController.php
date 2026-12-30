<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\PendaftarKegiatan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $query = Kegiatan::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('lokasi', 'like', '%' . $search . '%');
            });
        }

        if ($status === 'dibuka') {
            $query->pendaftaranDibuka();
        } elseif ($status === 'ditutup') {
            $query->pendaftaranDitutup();
        } elseif ($status === 'tidak_aktif') {
            $query->where('buka_pendaftaran', false);
        } else {
            $status = '';
        }

        // Urutkan kegiatan yang sedang membuka pendaftaran paling atas (batas terdekat)
        $today = now()->toDateString();
        $kegiatan = $query
            ->orderByRaw("CASE WHEN buka_pendaftaran = 1 AND batas_pendaftaran IS NOT NULL AND DATE(batas_pendaftaran) >= ? THEN 0 ELSE 1 END", [$today])
            ->orderByDesc('tanggal')
            ->get();

        return view('public.kegiatan.index', compact('kegiatan', 'search', 'status'));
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

        // Honeypot anti-spam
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

        $tipe = $request->input('tipe_pendaftaran', 'individu');
        if ($tipe === 'beregu') {
            return $this->storeDaftarBeregu($request, $kegiatan);
        }

        return $this->storeDaftarIndividu($request, $kegiatan);
    }

    private function storeDaftarIndividu(Request $request, Kegiatan $kegiatan)
    {
        $namaClean     = trim((string) preg_replace('/\s+/', ' ', (string) $request->input('nama', '')));
        $emailClean    = mb_strtolower(trim((string) $request->input('email', '')));
        $hpDigits      = PendaftarKegiatan::normalisasiNoHp((string) $request->input('no_hp', ''));
        $namaTimClean  = trim((string) preg_replace('/\s+/', ' ', (string) $request->input('nama_tim', '')));
        $instansiClean = trim((string) $request->input('asal_instansi', ''));
        $catatanClean  = trim((string) $request->input('catatan', ''));

        $request->merge([
            'tipe_pendaftaran' => 'individu',
            'nama'             => $namaClean,
            'email'            => $emailClean,
            'no_hp'            => $hpDigits,
            'nama_tim'         => $namaTimClean !== '' ? $namaTimClean : null,
            'asal_instansi'    => $instansiClean !== '' ? $instansiClean : null,
            'catatan'          => $catatanClean !== '' ? $catatanClean : null,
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
                'kode_kelompok'    => null,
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

        // Tetap kompatibel bila pengguna mendaftar beregu satu per satu dengan nama_tim sama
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
                'kode'          => $pendaftar->kode_registrasi,
                'kode_kelompok' => null,
                'nama'          => $pendaftar->nama,
                'kegiatan'      => $kegiatan->nama,
                'tipe'          => filled($pendaftar->nama_tim) ? 'Beregu' : 'Individu',
                'nama_tim'      => $pendaftar->nama_tim,
                'waktu'         => $pendaftar->created_at?->translatedFormat('d F Y, H:i') . ' WITA',
                'anggota_tim'   => $anggotaTimSesi,
            ]);
    }

    /**
     * Pendaftaran beregu sekaligus dalam satu transaksi DB.
     * Setiap anggota tetap disimpan sebagai satu baris peserta dengan kode_kelompok unik bersama.
     */
    private function storeDaftarBeregu(Request $request, Kegiatan $kegiatan)
    {
        $namaTimClean  = trim((string) preg_replace('/\s+/', ' ', (string) $request->input('nama_tim', '')));
        $emailTimClean = mb_strtolower(trim((string) $request->input('email', '')));
        $instansiTim   = trim((string) $request->input('asal_instansi', ''));
        $catatanTim    = trim((string) $request->input('catatan', ''));

        $rawAnggota = is_array($request->input('anggota')) ? array_values($request->input('anggota')) : [];
        $normalizedAnggota = [];
        foreach ($rawAnggota as $row) {
            if (!is_array($row)) {
                continue;
            }
            $n = trim((string) preg_replace('/\s+/', ' ', (string) ($row['nama'] ?? '')));
            $h = PendaftarKegiatan::normalisasiNoHp((string) ($row['no_hp'] ?? ''));
            $e = mb_strtolower(trim((string) ($row['email'] ?? '')));
            $i = trim((string) ($row['asal_instansi'] ?? ''));
            $normalizedAnggota[] = [
                'nama'          => $n,
                'no_hp'         => $h,
                'email'         => $e !== '' ? $e : $emailTimClean,
                'asal_instansi' => $i !== '' ? $i : ($instansiTim !== '' ? $instansiTim : null),
            ];
        }

        $request->merge([
            'tipe_pendaftaran' => 'beregu',
            'nama_tim'         => $namaTimClean,
            'email'            => $emailTimClean,
            'asal_instansi'    => $instansiTim !== '' ? $instansiTim : null,
            'catatan'          => $catatanTim !== '' ? $catatanTim : null,
            'anggota'          => $normalizedAnggota,
        ]);

        $validated = $request->validate([
            'nama_tim'                => ['required', 'string', 'max:255'],
            'email'                   => ['required', 'email', 'max:255'],
            'asal_instansi'           => ['nullable', 'string', 'max:255'],
            'catatan'                 => ['nullable', 'string', 'max:1000'],
            'anggota'                 => ['required', 'array', 'min:2', 'max:30'],
            'anggota.*.nama'          => ['required', 'string', 'max:255'],
            'anggota.*.no_hp'         => ['required', 'string', 'regex:/^[0-9]{8,20}$/'],
            'anggota.*.email'         => ['nullable', 'email', 'max:255'],
            'anggota.*.asal_instansi' => ['nullable', 'string', 'max:255'],
            'persetujuan_data'        => ['accepted'],
        ], [
            'nama_tim.required'         => 'Nama tim wajib diisi untuk pendaftaran beregu.',
            'email.required'            => 'Email kontak tim wajib diisi.',
            'email.email'               => 'Format email kontak tim tidak valid.',
            'anggota.required'          => 'Data anggota tim wajib diisi.',
            'anggota.min'               => 'Pendaftaran beregu minimal terdiri dari 2 anggota.',
            'anggota.max'               => 'Maksimal 30 anggota per pengiriman tim.',
            'anggota.*.nama.required'   => 'Nama setiap anggota tim wajib diisi.',
            'anggota.*.no_hp.required'  => 'Nomor HP setiap anggota tim wajib diisi.',
            'anggota.*.no_hp.regex'     => 'Nomor HP anggota tim hanya boleh berisi angka (8–20 digit).',
            'anggota.*.email.email'     => 'Format email anggota tim tidak valid.',
            'persetujuan_data.accepted' => 'Anda harus menyetujui pernyataan penggunaan data pendaftaran.',
        ]);

        // Cek duplikasi internal di dalam form tim yang sama
        $seen = [];
        foreach ($validated['anggota'] as $idx => $ang) {
            $key = mb_strtolower($ang['nama']) . '|' . $ang['no_hp'];
            if (isset($seen[$key])) {
                return back()
                    ->withInput($request->except('website'))
                    ->withErrors([
                        "anggota.$idx.nama" => "Anggota \"{$ang['nama']}\" dengan nomor HP {$ang['no_hp']} diisi ganda dalam formulir ini.",
                    ]);
            }
            $seen[$key] = true;
        }

        // Cek duplikasi terhadap pendaftar yang sudah tersimpan di DB
        foreach ($validated['anggota'] as $idx => $ang) {
            $exists = PendaftarKegiatan::where('kegiatan_id', $kegiatan->id)
                ->whereRaw('LOWER(nama) = ?', [mb_strtolower($ang['nama'])])
                ->where('no_hp', $ang['no_hp'])
                ->exists();
            if ($exists) {
                return back()
                    ->withInput($request->except('website'))
                    ->withErrors([
                        "anggota.$idx.nama" => "Peserta \"{$ang['nama']}\" ({$ang['no_hp']}) sudah terdaftar pada kegiatan ini.",
                    ]);
            }
        }

        $kodeKelompok = 'TIM-' . strtoupper(Str::random(8));
        $createdMembers = [];

        try {
            DB::transaction(function () use ($kegiatan, $validated, $kodeKelompok, &$createdMembers) {
                foreach ($validated['anggota'] as $ang) {
                    $p = $kegiatan->pendaftar()->create([
                        'nama'             => $ang['nama'],
                        'email'            => $ang['email'] ?: $validated['email'],
                        'no_hp'            => $ang['no_hp'],
                        'nama_tim'         => $validated['nama_tim'],
                        'kode_kelompok'    => $kodeKelompok,
                        'asal_instansi'    => $ang['asal_instansi'] ?? $validated['asal_instansi'],
                        'catatan'          => $validated['catatan'],
                        'status_kehadiran' => PendaftarKegiatan::STATUS_BELUM_DICATAT,
                    ]);
                    $createdMembers[] = [
                        'kode'  => $p->kode_registrasi,
                        'nama'  => $p->nama,
                        'waktu' => $p->created_at?->translatedFormat('d F Y, H:i') . ' WITA',
                    ];
                }
            });
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return back()
                    ->withInput($request->except('website'))
                    ->withErrors([
                        'nama_tim' => 'Salah satu anggota tim sudah terdaftar pada kegiatan ini. Tidak ada data yang disimpan.',
                    ]);
            }
            throw $e;
        }

        $first = $createdMembers[0];

        return redirect()
            ->route('kegiatan.daftar', $kegiatan->id)
            ->with('registrasi_berhasil', [
                'kode'          => $first['kode'],
                'kode_kelompok' => $kodeKelompok,
                'nama'          => null,
                'kegiatan'      => $kegiatan->nama,
                'tipe'          => 'Beregu',
                'nama_tim'      => $validated['nama_tim'],
                'waktu'         => $first['waktu'],
                'anggota_tim'   => $createdMembers,
            ]);
    }
}
