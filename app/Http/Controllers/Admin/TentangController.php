<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TentangController extends Controller
{
    public function edit()
    {
        $pengaturan = Pengaturan::pluck('value', 'key')->toArray();
        return view('admin.tentang.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'tentang_apa_itu'      => ['nullable', 'string'],
            'tentang_tugas_fungsi' => ['nullable', 'string'],
            'tentang_program'      => ['nullable', 'string'],

            'alamat'               => ['nullable', 'string', 'max:255'],
            'kontak_person'        => ['nullable', 'string', 'max:255'],
            'telepon'              => ['nullable', 'string', 'max:50'],
            'wa_link'              => ['nullable', 'string', 'max:255'],
            'email'                => ['nullable', 'string', 'max:255'],
            'instagram'            => ['nullable', 'string', 'max:255'],
            'ig_link'              => ['nullable', 'string', 'max:255'],
            'jam_kerja'            => ['nullable', 'string', 'max:255'],

            'footer_deskripsi'     => ['nullable', 'string'],
            'footer_copyright'     => ['nullable', 'string', 'max:255'],

            'logo'                 => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'banner'               => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        // Simpan semua input teks
        foreach (collect($data)->except(['logo', 'banner'])->toArray() as $key => $value) {
            Pengaturan::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Upload Logo
        if ($request->hasFile('logo')) {
            $old = Pengaturan::where('key', 'logo')->value('value');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
            $path = $request->file('logo')->store('pengaturan', 'public');
            Pengaturan::updateOrCreate(['key' => 'logo'], ['value' => $path]);
        }

        // Upload Banner
        if ($request->hasFile('banner')) {
            $old = Pengaturan::where('key', 'banner')->value('value');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
            $path = $request->file('banner')->store('pengaturan', 'public');
            Pengaturan::updateOrCreate(['key' => 'banner'], ['value' => $path]);
        }

        return redirect()->route('admin.tentang.edit')
            ->with('success', 'Halaman Tentang, Kontak, Footer, Logo & Banner berhasil diperbarui.');
    }
}