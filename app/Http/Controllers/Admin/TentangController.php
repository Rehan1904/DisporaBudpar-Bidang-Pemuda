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
        $rules = [
            'tentang_apa_itu'      => ['nullable', 'string'],
            'tentang_tugas_fungsi' => ['nullable', 'string'],
            'tentang_program'      => ['nullable', 'string'],

            'alamat'               => ['nullable', 'string', 'max:255'],
            'kontak_person'        => ['nullable', 'string', 'max:255'],
            'telepon'              => ['nullable', 'string', 'max:50'],
            'wa_link'              => ['nullable', 'url:http,https', 'max:255'],
            'email'                => ['nullable', 'email', 'max:255'],
            'instagram'            => ['nullable', 'string', 'max:255'],
            'ig_link'              => ['nullable', 'url:http,https', 'max:255'],
            'jam_kerja'            => ['nullable', 'string', 'max:255'],

            'footer_deskripsi'     => ['nullable', 'string'],
            'footer_copyright'     => ['nullable', 'string', 'max:255'],

            'logo'                 => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'banner'               => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'tentang_gambar'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];

        $messages = [
            'wa_link.url'          => 'Link WhatsApp tidak valid! Harus diawali http:// atau https://.',
            'wa_link.max'          => 'Link WhatsApp maksimal 255 karakter.',
            'email.email'          => 'Format email tidak valid.',
            'email.max'            => 'Email maksimal 255 karakter.',
            'ig_link.url'          => 'Link Instagram tidak valid! Harus diawali http:// atau https://.',
            'ig_link.max'          => 'Link Instagram maksimal 255 karakter.',

            'logo.image'           => 'Logo harus berupa file gambar.',
            'logo.mimes'           => 'Format logo tidak sesuai! Gunakan JPG, JPEG, PNG, atau WEBP.',
            'logo.max'             => 'Ukuran logo terlalu besar! Maksimal 5 MB.',

            'banner.image'         => 'Banner harus berupa file gambar.',
            'banner.mimes'         => 'Format banner tidak sesuai! Gunakan JPG, JPEG, PNG, atau WEBP.',
            'banner.max'           => 'Ukuran banner terlalu besar! Maksimal 5 MB.',

            'tentang_gambar.image' => 'Gambar Bidang Pemuda harus berupa file gambar.',
            'tentang_gambar.mimes' => 'Format gambar Bidang Pemuda tidak sesuai! Gunakan JPG, JPEG, PNG, atau WEBP.',
            'tentang_gambar.max'   => 'Ukuran gambar Bidang Pemuda terlalu besar! Maksimal 5 MB.',
        ];

        $data = $request->validate($rules, $messages);

        foreach (collect($data)->except(['logo', 'banner', 'tentang_gambar'])->toArray() as $key => $value) {
            Pengaturan::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        if ($request->hasFile('logo')) {
            $old = Pengaturan::where('key', 'logo')->value('value');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
            $path = $request->file('logo')->store('pengaturan', 'public');
            Pengaturan::updateOrCreate(['key' => 'logo'], ['value' => $path]);
        }

        if ($request->hasFile('banner')) {
            $old = Pengaturan::where('key', 'banner')->value('value');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
            $path = $request->file('banner')->store('pengaturan', 'public');
            Pengaturan::updateOrCreate(['key' => 'banner'], ['value' => $path]);
        }

        if ($request->hasFile('tentang_gambar')) {
            $old = Pengaturan::where('key', 'tentang_gambar')->value('value');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
            $path = $request->file('tentang_gambar')->store('pengaturan', 'public');
            Pengaturan::updateOrCreate(['key' => 'tentang_gambar'], ['value' => $path]);
        }

        return redirect()->route('admin.tentang.edit')
            ->with('sukses', 'Halaman Tentang, Kontak, Footer, Logo, Banner & Gambar Bidang Pemuda berhasil diperbarui.');
    }
}