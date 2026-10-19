<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $query = Kegiatan::query();

        if ($search !== '') {
            $query->where('nama', 'like', '%' . $search . '%');
        }

        $kegiatan = $query->orderByDesc('tanggal')->paginate(10)->withQueryString();

        return view('admin.kegiatan.index', compact('kegiatan', 'search'));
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
        if ($kegiatan->gambar && !Str::startsWith($kegiatan->gambar, ['http://', 'https://'])) {
            Storage::disk('public')->delete($kegiatan->gambar);
        }

        // Dokumentasi terkait tidak dihapus otomatis (FK nullOnDelete di migration
        // sebenarnya membuat kegiatan_id jadi null — jadi foto tetap ada sebagai galeri)
        $kegiatan->delete();

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('sukses', 'Kegiatan berhasil dihapus.');
    }

    private function validateData(Request $request, bool $isUpdate = false): array
    {
        $validated = $request->validate([
            'nama'              => ['required', 'string', 'max:255'],
            'tanggal'           => ['required', 'date'],
            'lokasi'            => ['nullable', 'string', 'max:255'],
            'penyelenggara'     => ['nullable', 'string', 'max:255'],
            'peserta'           => ['nullable', 'integer', 'min:0'],
            'deskripsi'         => ['nullable', 'string'],
            'deskripsi_lengkap' => ['nullable', 'string'],
            'gambar'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'nama.required'    => 'Nama kegiatan wajib diisi.',
            'tanggal.required' => 'Tanggal kegiatan wajib diisi.',
            'tanggal.date'     => 'Format tanggal tidak valid.',
            'peserta.integer'  => 'Jumlah peserta harus berupa angka.',
            'gambar.image'     => 'File harus berupa gambar.',
            'gambar.mimes'     => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'       => 'Ukuran gambar maksimal 3 MB.',
        ]);

        unset($validated['gambar']);

        return $validated;
    }
}