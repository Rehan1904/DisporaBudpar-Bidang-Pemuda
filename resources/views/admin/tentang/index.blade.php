@extends('admin.layouts.app')

@section('title', 'Halaman Tentang')
@section('page-title', 'Halaman Tentang')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Edit Halaman Tentang</h2>
            <p class="text-muted small mb-0">Ubah teks informasi yang tampil di halaman publik "Tentang".</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.tentang.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="tentang_apa_itu" class="form-label fw-semibold">Apa itu Bidang Pemuda?</label>
                    <textarea name="tentang_apa_itu" id="tentang_apa_itu" rows="4" 
                              class="form-control @error('tentang_apa_itu') is-invalid @enderror" 
                              placeholder="Jelaskan secara singkat mengenai Bidang Pemuda...">{{ old('tentang_apa_itu', $pengaturan['tentang_apa_itu'] ?? '') }}</textarea>
                    @error('tentang_apa_itu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label for="tentang_tugas_fungsi" class="form-label fw-semibold">Tugas dan Fungsi</label>
                    <textarea name="tentang_tugas_fungsi" id="tentang_tugas_fungsi" rows="6" 
                              class="form-control @error('tentang_tugas_fungsi') is-invalid @enderror" 
                              placeholder="1. Menyusun kebijakan...&#10;2. Melaksanakan pembinaan...">{{ old('tentang_tugas_fungsi', $pengaturan['tentang_tugas_fungsi'] ?? '') }}</textarea>
                    <div class="form-text">Gunakan tombol Enter untuk membuat baris baru.</div>
                    @error('tentang_tugas_fungsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label for="tentang_program" class="form-label fw-semibold">Program Kepemudaan</label>
                    <textarea name="tentang_program" id="tentang_program" rows="4" 
                              class="form-control @error('tentang_program') is-invalid @enderror" 
                              placeholder="Jelaskan mengenai program-program kepemudaan...">{{ old('tentang_program', $pengaturan['tentang_program'] ?? '') }}</textarea>
                    @error('tentang_program') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

@endsection