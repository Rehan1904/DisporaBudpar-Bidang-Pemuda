<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $query = Anggota::query();

        if ($search !== '') {
            $query->where('nama', 'like', '%' . $search . '%');
        }

        $anggota = $query->orderBy('id')->paginate(10)->withQueryString();

        return view('admin.anggota.index', compact('anggota', 'search'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('anggota', 'public');
        }

        Anggota::create($data);

        return redirect()
            ->route('admin.anggota.index')
            ->with('sukses', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggota)
    {
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('foto')) {
            // Hapus file lama kalau itu file lokal (bukan URL eksternal)
            if ($anggota->foto && !Str::startsWith($anggota->foto, ['http://', 'https://'])) {
                Storage::disk('public')->delete($anggota->foto);
            }

            $data['foto'] = $request->file('foto')->store('anggota', 'public');
        }

        $anggota->update($data);

        return redirect()
            ->route('admin.anggota.index')
            ->with('sukses', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota)
    {
        if ($anggota->foto && !Str::startsWith($anggota->foto, ['http://', 'https://'])) {
            Storage::disk('public')->delete($anggota->foto);
        }

        $anggota->delete();

        return redirect()
            ->route('admin.anggota.index')
            ->with('sukses', 'Anggota berhasil dihapus.');
    }

    /**
     * Validasi data anggota (dipakai store & update).
     */
    private function validateData(Request $request): array
    {
        $validated = $request->validate([
            'nama'    => ['required', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'status'  => ['required', 'in:Aktif,Tidak Aktif'],
            'foto'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max'      => 'Nama maksimal 255 karakter.',
            'status.required' => 'Status wajib dipilih.',
            'status.in'     => 'Status tidak valid.',
            'foto.image'    => 'File harus berupa gambar.',
            'foto.mimes'    => 'Format foto harus jpg, jpeg, png, atau webp.',
            'foto.max'      => 'Ukuran foto maksimal 3 MB.',
        ]);

        // 'foto' jangan masuk mass assign kalau bukan hasil upload
        // (jika tidak upload saat update, kita pertahankan yang lama)
        unset($validated['foto']);

        return $validated;
    }
}