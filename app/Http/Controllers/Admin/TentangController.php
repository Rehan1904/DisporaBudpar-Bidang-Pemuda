<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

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
            'tentang_apa_itu'     => ['nullable', 'string'],
            'tentang_tugas_fungsi'=> ['nullable', 'string'],
            'tentang_program'     => ['nullable', 'string'],
        ]);

        foreach ($data as $key => $value) {
            Pengaturan::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->route('admin.tentang.edit')
            ->with('sukses', 'Halaman Tentang berhasil diperbarui.');
    }
}