@extends('admin.layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3">Pengaturan Akun</h2>
                    <p class="text-muted small mb-4">Perbarui nama dan kata sandi akun admin Anda.</p>

                    <form method="POST" action="{{ route('admin.profil.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name"
                                   value="{{ old('name', auth()->user()->name) }}"
                                   class="form-control @error('name') is-invalid @enderror" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email (Tidak dapat diubah)</label>
                            <input type="email" id="email"
                                   value="{{ auth()->user()->email }}"
                                   class="form-control" disabled readonly>
                        </div>

                        <hr class="my-4">
                        <h3 class="h6 fw-bold mb-3">Ganti Password</h3>
                        <p class="text-muted small mb-3">Biarkan kosong jika tidak ingin mengganti password.</p>

                        <div class="mb-3">
                            <label for="password_lama" class="form-label fw-semibold">Password Lama</label>
                            <input type="password" name="password_lama" id="password_lama"
                                   class="form-control @error('password_lama') is-invalid @enderror">
                            @error('password_lama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_baru" class="form-label fw-semibold">Password Baru</label>
                            <input type="password" name="password_baru" id="password_baru"
                                   class="form-control @error('password_baru') is-invalid @enderror">
                            @error('password_baru') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Minimal 8 karakter.</div>
                        </div>

                        <div class="mb-4">
                            <label for="password_baru_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
                            <input type="password" name="password_baru_confirmation" id="password_baru_confirmation"
                                   class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection