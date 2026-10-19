<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $query = Pendaftaran::query();

        if ($search !== '') {
            $query->where('judul', 'like', '%' . $search . '%');
        }

        $pendaftaran = $query->orderByDesc('batas_pendaftaran')->paginate(10)->withQueryString();

        return view('admin.pendaftaran.index', compact('pendaftaran', 'search'));
    }

    public function create()
    {
        return view('admin.pendaftaran.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request, false);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pendaftaran', 'public');
        }

        Pendaftaran::create($data);

        return redirect()
            ->route('admin.pendaftaran.index')
            ->with('sukses', 'Pendaftaran berhasil ditambahkan.');
    }

    public function edit(Pendaftaran $pendaftaran)
    {
        return view('admin.pendaftaran.edit', compact('pendaftaran'));
    }

    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $data = $this->validateData($request, true);

        if ($request->hasFile('foto')) {
            if ($pendaftaran->foto && !Str::startsWith($pendaftaran->foto, ['http://', 'https://'])) {
                Storage::disk('public')->delete($pendaftaran->foto);
            }

            $data['foto'] = $request->file('foto')->store('pendaftaran', 'public');
        }

        $pendaftaran->update($data);

        return redirect()
            ->route('admin.pendaftaran.index')
            ->with('sukses', 'Pendaftaran berhasil diperbarui.');
    }

    public function destroy(Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->foto && !Str::startsWith($pendaftaran->foto, ['http://', 'https://'])) {
            Storage::disk('public')->delete($pendaftaran->foto);
        }

        $pendaftaran->delete();

        return redirect()
            ->route('admin.pendaftaran.index')
            ->with('sukses', 'Pendaftaran berhasil dihapus.');
    }

    private function validateData(Request $request, bool $isUpdate = false): array
    {
        $validated = $request->validate([
            'judul'             => ['required', 'string', 'max:255'],
            'deskripsi'         => ['required', 'string'],
            'foto'              => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'link_pendaftaran'  => ['required', 'url', 'max:255'],
            'batas_pendaftaran' => ['required', 'date'],
            'penyelenggara'     => ['nullable', 'string', 'max:255'],
            'lokasi'            => ['nullable', 'string', 'max:255'],
            'kategori'          => ['nullable', 'string', 'max:100'],
            'tanggal_lomba'     => ['nullable', 'date'],
        ], [
            'judul.required'             => 'Judul pendaftaran wajib diisi.',
            'deskripsi.required'         => 'Deskripsi wajib diisi.',
            'foto.image'                 => 'File harus berupa gambar.',
            'foto.mimes'                 => 'Format foto harus jpg, jpeg, png, atau webp.',
            'foto.max'                   => 'Ukuran foto maksimal 3 MB.',
            'link_pendaftaran.required'  => 'Link pendaftaran wajib diisi.',
            'link_pendaftaran.url'       => 'Format link tidak valid. Harus diawali http:// atau https://',
            'batas_pendaftaran.required' => 'Batas pendaftaran wajib diisi.',
            'batas_pendaftaran.date'     => 'Format batas pendaftaran tidak valid.',
            'tanggal_lomba.date'         => 'Format tanggal lomba tidak valid.',
        ]);

        unset($validated['foto']);

        return $validated;
    }
}