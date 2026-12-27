<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokumentasi;
use App\Models\Kegiatan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DokumentasiController extends Controller
{
    public function index(Request $request)
    {
        $search     = trim((string) $request->query('q', ''));
        $tahun      = $request->query('tahun');
        $kegiatanId = trim((string) $request->query('kegiatan_id', ''));

        $query = Dokumentasi::with('kegiatan');

        if ($search !== '') {
            $query->where('nama', 'like', '%' . $search . '%');
        }

        if ($tahun !== null && $tahun !== '') {
            $query->where('tahun', (int) $tahun);
        }

        if ($kegiatanId === 'umum') {
            $query->whereNull('kegiatan_id');
        } elseif ($kegiatanId !== '' && ctype_digit($kegiatanId)) {
            $query->where('kegiatan_id', (int) $kegiatanId);
        } else {
            $kegiatanId = '';
        }

        $dokumentasi = $query->orderByDesc('tanggal')->orderByDesc('id')->paginate(12)->withQueryString();

        $daftarTahun = Dokumentasi::whereNotNull('tahun')
                                  ->distinct()
                                  ->orderByDesc('tahun')
                                  ->pluck('tahun');

        $daftarKegiatan = Kegiatan::orderBy('nama')->get(['id', 'nama']);

        return view('admin.dokumentasi.index', compact(
            'dokumentasi',
            'search',
            'tahun',
            'kegiatanId',
            'daftarTahun',
            'daftarKegiatan'
        ));
    }

    public function create()
    {
        $daftarKegiatan = Kegiatan::orderBy('nama')->get();

        return view('admin.dokumentasi.create', compact('daftarKegiatan'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request, false);

        $data['gambar'] = $request->file('gambar')->store('dokumentasi', 'public');
        $data['tahun']  = Carbon::parse($data['tanggal'])->year;

        Dokumentasi::create($data);

        return redirect()
            ->route('admin.dokumentasi.index')
            ->with('sukses', 'Dokumentasi berhasil ditambahkan.');
    }

    public function edit(Dokumentasi $dokumentasi)
    {
        $daftarKegiatan = Kegiatan::orderBy('nama')->get();

        return view('admin.dokumentasi.edit', compact('dokumentasi', 'daftarKegiatan'));
    }

    public function update(Request $request, Dokumentasi $dokumentasi)
    {
        $data = $this->validateData($request, true);

        if ($request->hasFile('gambar')) {
            if ($dokumentasi->gambar && !Str::startsWith($dokumentasi->gambar, ['http://', 'https://'])) {
                Storage::disk('public')->delete($dokumentasi->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('dokumentasi', 'public');
        }

        $data['tahun'] = Carbon::parse($data['tanggal'])->year;

        $dokumentasi->update($data);

        return redirect()
            ->route('admin.dokumentasi.index')
            ->with('sukses', 'Dokumentasi berhasil diperbarui.');
    }

    public function destroy(Dokumentasi $dokumentasi)
    {
        if ($dokumentasi->gambar && !Str::startsWith($dokumentasi->gambar, ['http://', 'https://'])) {
            Storage::disk('public')->delete($dokumentasi->gambar);
        }

        $dokumentasi->delete();

        return redirect()
            ->route('admin.dokumentasi.index')
            ->with('sukses', 'Dokumentasi berhasil dihapus.');
    }

    private function validateData(Request $request, bool $isUpdate = false): array
    {
        $validated = $request->validate([
            'kegiatan_id' => ['nullable', 'exists:kegiatan,id'],
            'gambar'      => $isUpdate
                ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072']
                : ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'nama'        => ['nullable', 'string', 'max:255'],
            'tanggal'     => ['required', 'date'],
        ], [
            'gambar.required' => 'Foto dokumentasi wajib diunggah.',
            'gambar.image'    => 'File harus berupa gambar.',
            'gambar.mimes'    => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'      => 'Ukuran gambar maksimal 3 MB.',
            'tanggal.required' => 'Tanggal dokumentasi wajib diisi.',
            'tanggal.date'    => 'Format tanggal tidak valid.',
            'kegiatan_id.exists' => 'Kegiatan yang dipilih tidak ditemukan.',
        ]);

        unset($validated['gambar']);

        return $validated;
    }
}