<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\PendaftarKegiatan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $statusPendaftaran = trim((string) $request->query('status_pendaftaran', ''));

        $query = Kegiatan::withCount([
            'dokumentasi',
            'pendaftar',
            'pendaftar as jumlah_hadir' => fn ($q) => $q->where('status_kehadiran', PendaftarKegiatan::STATUS_HADIR),
        ]);

        if ($search !== '') {
            $query->where('nama', 'like', '%' . $search . '%');
        }

        if ($statusPendaftaran === 'dibuka') {
            $query->pendaftaranDibuka();
        } elseif ($statusPendaftaran === 'ditutup') {
            $query->pendaftaranDitutup();
        } elseif ($statusPendaftaran === 'tidak_aktif') {
            $query->where('buka_pendaftaran', false);
        } else {
            $statusPendaftaran = '';
        }

        $kegiatan = $query->orderByDesc('tanggal')->paginate(10)->withQueryString();

        return view('admin.kegiatan.index', compact('kegiatan', 'search', 'statusPendaftaran'));
    }

    public function create()
    {
        return view('admin.kegiatan.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request, false);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('kegiatan', 'public');
        }

        Kegiatan::create($data);

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('sukses', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan)
    {
        return view('admin.kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $data = $this->validateData($request, true);

        if ($request->hasFile('gambar')) {
            if ($kegiatan->gambar && !Str::startsWith($kegiatan->gambar, ['http://', 'https://'])) {
                Storage::disk('public')->delete($kegiatan->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('kegiatan', 'public');
        }

        $kegiatan->update($data);

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('sukses', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        $jumlahPendaftar = $kegiatan->pendaftar()->count();
        if ($jumlahPendaftar > 0) {
            return redirect()
                ->route('admin.kegiatan.index')
                ->with('error', "Kegiatan \"{$kegiatan->nama}\" tidak dapat dihapus karena sudah memiliki {$jumlahPendaftar} pendaftar. Anda dapat menutup pendaftaran pada halaman Edit.");
        }

        $gambarLama = $kegiatan->gambar;

        try {
            // Dokumentasi terkait tetap tersimpan sebagai galeri umum (FK nullOnDelete)
            $kegiatan->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.kegiatan.index')
                ->with('error', 'Kegiatan tidak dapat dihapus karena masih memiliki data terkait.');
        }

        if ($gambarLama && !Str::startsWith($gambarLama, ['http://', 'https://'])) {
            Storage::disk('public')->delete($gambarLama);
        }

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('sukses', 'Kegiatan berhasil dihapus.');
    }

    private function validateData(Request $request, bool $isUpdate = false): array
    {
        $request->merge([
            'buka_pendaftaran' => $request->boolean('buka_pendaftaran') ? 1 : 0,
        ]);

        $validated = $request->validate([
            'nama'              => ['required', 'string', 'max:255'],
            'tanggal'           => ['required', 'date'],
            'lokasi'            => ['nullable', 'string', 'max:255'],
            'penyelenggara'     => ['nullable', 'string', 'max:255'],
            'peserta'           => ['nullable', 'integer', 'min:0'],
            'buka_pendaftaran'  => ['boolean'],
            'batas_pendaftaran' => ['nullable', 'required_if:buka_pendaftaran,1', 'date'],
            'deskripsi'         => ['nullable', 'string'],
            'deskripsi_lengkap' => ['nullable', 'string'],
            'gambar'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'nama.required'                 => 'Nama kegiatan wajib diisi.',
            'tanggal.required'              => 'Tanggal kegiatan wajib diisi.',
            'tanggal.date'                  => 'Format tanggal tidak valid.',
            'peserta.integer'               => 'Jumlah peserta lama harus berupa angka.',
            'batas_pendaftaran.required_if' => 'Batas pendaftaran wajib diisi jika pendaftaran online diaktifkan.',
            'batas_pendaftaran.date'        => 'Format batas pendaftaran tidak valid.',
            'gambar.image'                  => 'File harus berupa gambar.',
            'gambar.mimes'                  => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'                    => 'Ukuran gambar maksimal 3 MB.',
        ]);

        $validated['buka_pendaftaran'] = $request->boolean('buka_pendaftaran');
        unset($validated['gambar']);

        return $validated;
    }
}