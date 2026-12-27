<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\PendaftarKegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PendaftaranController extends Controller
{
    /**
     * Daftar pendaftar kegiatan/lomba yang masuk melalui formulir internal website.
     * Tabel legacy `pendaftaran` tetap disimpan utuh di database dan tidak digunakan di sini.
     */
    public function index(Request $request)
    {
        $search          = trim((string) $request->query('q', ''));
        $kegiatanId      = trim((string) $request->query('kegiatan_id', ''));
        $statusKehadiran = trim((string) $request->query('status_kehadiran', ''));

        $query = PendaftarKegiatan::with('kegiatan');

        if ($kegiatanId !== '' && ctype_digit($kegiatanId)) {
            $query->where('kegiatan_id', (int) $kegiatanId);
        } else {
            $kegiatanId = '';
        }

        if (in_array($statusKehadiran, PendaftarKegiatan::STATUS_KEHADIRAN_LIST, true)) {
            $query->where('status_kehadiran', $statusKehadiran);
        } else {
            $statusKehadiran = '';
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('no_hp', 'like', '%' . $search . '%')
                    ->orWhere('nama_tim', 'like', '%' . $search . '%')
                    ->orWhere('asal_instansi', 'like', '%' . $search . '%');
            });
        }

        $ringkasan = [
            'total'         => (clone $query)->count(),
            'hadir'         => (clone $query)->where('status_kehadiran', PendaftarKegiatan::STATUS_HADIR)->count(),
            'tidak_hadir'   => (clone $query)->where('status_kehadiran', PendaftarKegiatan::STATUS_TIDAK_HADIR)->count(),
            'belum_dicatat' => (clone $query)->where('status_kehadiran', PendaftarKegiatan::STATUS_BELUM_DICATAT)->count(),
        ];

        $pendaftar = $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $daftarKegiatan = Kegiatan::withCount('pendaftar')
            ->orderByDesc('tanggal')
            ->get(['id', 'nama', 'tanggal']);

        $kegiatanTerpilih = $kegiatanId !== ''
            ? $daftarKegiatan->firstWhere('id', (int) $kegiatanId)
            : null;

        return view('admin.pendaftaran.index', compact(
            'pendaftar',
            'search',
            'kegiatanId',
            'kegiatanTerpilih',
            'statusKehadiran',
            'daftarKegiatan',
            'ringkasan'
        ));
    }

    public function show(PendaftarKegiatan $pendaftar)
    {
        $pendaftar->load(['kegiatan' => fn ($q) => $q->withCount('dokumentasi')]);

        return view('admin.pendaftaran.show', compact('pendaftar'));
    }

    public function updateKehadiran(Request $request, PendaftarKegiatan $pendaftar)
    {
        $validated = $request->validate([
            'status_kehadiran' => ['required', Rule::in(PendaftarKegiatan::STATUS_KEHADIRAN_LIST)],
        ], [
            'status_kehadiran.required' => 'Status kehadiran wajib dipilih.',
            'status_kehadiran.in'       => 'Status kehadiran tidak valid.',
        ]);

        $pendaftar->update([
            'status_kehadiran' => $validated['status_kehadiran'],
        ]);

        return back()->with('sukses', "Status kehadiran {$pendaftar->nama} diperbarui menjadi \"{$validated['status_kehadiran']}\".");
    }

    public function updateKehadiranMassal(Request $request)
    {
        $validated = $request->validate([
            'pendaftar_ids'    => ['required', 'array', 'min:1'],
            'pendaftar_ids.*'  => ['required', 'integer', 'distinct', 'exists:pendaftar_kegiatan,id'],
            'status_kehadiran' => ['required', Rule::in([
                PendaftarKegiatan::STATUS_HADIR,
                PendaftarKegiatan::STATUS_TIDAK_HADIR,
            ])],
        ], [
            'pendaftar_ids.required'   => 'Pilih minimal satu peserta terlebih dahulu.',
            'pendaftar_ids.array'      => 'Format daftar peserta tidak valid.',
            'pendaftar_ids.min'        => 'Pilih minimal satu peserta terlebih dahulu.',
            'pendaftar_ids.*.integer'  => 'ID peserta tidak valid.',
            'pendaftar_ids.*.distinct' => 'Terdapat ID peserta duplikat pada pilihan.',
            'pendaftar_ids.*.exists'   => 'Salah satu peserta yang dipilih tidak ditemukan.',
            'status_kehadiran.required' => 'Pilih status kehadiran tujuan.',
            'status_kehadiran.in'       => 'Status kehadiran massal hanya mendukung Hadir atau Tidak Hadir.',
        ]);

        $ids = array_map('intval', $validated['pendaftar_ids']);
        $status = $validated['status_kehadiran'];

        $jumlahDiperbarui = DB::transaction(function () use ($ids, $status) {
            return PendaftarKegiatan::whereIn('id', $ids)->update([
                'status_kehadiran' => $status,
                'updated_at'       => now(),
            ]);
        });

        return back()->with('sukses', "Status kehadiran {$jumlahDiperbarui} peserta berhasil diperbarui menjadi \"{$status}\".");
    }

    public function destroy(PendaftarKegiatan $pendaftar)
    {
        $nama = $pendaftar->nama;
        $pendaftar->delete();

        return redirect()
            ->route('admin.pendaftaran.index')
            ->with('sukses', "Data pendaftar \"{$nama}\" berhasil dihapus.");
    }
}