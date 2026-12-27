<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get();

        $jumlahAdmin    = $users->where('role', User::ROLE_ADMIN)->count();
        $jumlahOperator = $users->where('role', User::ROLE_OPERATOR)->count();

        return view('admin.pengguna.index', compact('users', 'jumlahAdmin', 'jumlahOperator'));
    }

    public function create()
    {
        return view('admin.pengguna.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'role'     => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah digunakan oleh akun lain.',
            'role.required'      => 'Hak akses wajib dipilih.',
            'role.in'            => 'Hak akses tidak valid.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => mb_strtolower(trim($validated['email'])),
            'role'     => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('sukses', 'Akun pengguna internal berhasil ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        $isLastAdmin = $pengguna->isAdmin()
            && User::where('role', User::ROLE_ADMIN)->count() <= 1;

        return view('admin.pengguna.edit', compact('pengguna', 'isLastAdmin'));
    }

    public function update(Request $request, User $pengguna)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pengguna->id)],
            'role'     => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah digunakan oleh akun lain.',
            'role.required'      => 'Hak akses wajib dipilih.',
            'role.in'            => 'Hak akses tidak valid.',
            'password.min'       => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Lindungi agar Administrator Utama terakhir tidak diturunkan hak aksesnya
        if ($pengguna->isAdmin() && $validated['role'] !== User::ROLE_ADMIN) {
            $jumlahAdmin = User::where('role', User::ROLE_ADMIN)->count();
            if ($jumlahAdmin <= 1) {
                return back()
                    ->withInput()
                    ->withErrors(['role' => 'Tidak dapat menurunkan hak akses Administrator Utama terakhir.']);
            }
        }

        $pengguna->name  = $validated['name'];
        $pengguna->email = mb_strtolower(trim($validated['email']));
        $pengguna->role  = $validated['role'];

        if (!empty($validated['password'])) {
            $pengguna->password = Hash::make($validated['password']);
        }

        $pengguna->save();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('sukses', 'Akun pengguna berhasil diperbarui.');
    }

    public function destroy(User $pengguna)
    {
        if ($pengguna->id === auth()->id()) {
            return redirect()
                ->route('admin.pengguna.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($pengguna->isAdmin() && User::where('role', User::ROLE_ADMIN)->count() <= 1) {
            return redirect()
                ->route('admin.pengguna.index')
                ->with('error', 'Tidak dapat menghapus Administrator Utama terakhir.');
        }

        $nama = $pengguna->name;
        $pengguna->delete();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('sukses', "Akun \"{$nama}\" berhasil dihapus.");
    }
}
