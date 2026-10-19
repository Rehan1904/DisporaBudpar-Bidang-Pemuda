<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit()
    {
        return view('admin.profil.index');
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'password_lama'    => ['nullable', 'required_with:password_baru', 'string'],
            'password_baru'    => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'             => 'Nama wajib diisi.',
            'password_lama.required_with'=> 'Password lama wajib diisi jika ingin mengganti password.',
            'password_baru.min'         => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed'   => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->name = $request->name;

        // Cek jika user ingin mengganti password
        if ($request->filled('password_lama')) {
            if (!Hash::check($request->password_lama, $user->password)) {
                return back()->withErrors(['password_lama' => 'Password lama salah.']);
            }
            $user->password = Hash::make($request->password_baru);
        }

        $user->save();

        return redirect()->route('admin.profil.edit')
            ->with('sukses', 'Profil berhasil diperbarui.');
    }
}