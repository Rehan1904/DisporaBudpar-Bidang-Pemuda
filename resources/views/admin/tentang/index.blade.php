@extends('admin.layouts.app')

@section('title', 'Kelola Halaman Tentang')
@section('page-title', 'Halaman Tentang')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Kelola Halaman Tentang &amp; Kontak</h1>
            <p class="text-muted mb-0">Ubah penjelasan, kontak, lokasi, logo, banner, dan footer website.</p>
        </div>
    </div>

    {{-- ALERT MERAH JIKA VALIDASI GAGAL / FORMAT TIDAK SESUAI --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Gagal menyimpan!</strong> Ada kesalahan pada input atau file yang diupload:
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.tentang.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- LOGO, BANNER & GAMBAR TENTANG (Card tunggal, tidak duplikat) --}}
        <div class="card mb-4">
            <div class="card-header fw-bold">Logo, Foto Spanduk &amp; Gambar Bidang Pemuda</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Logo Website (Navbar)</label>
                        <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted d-block mt-1">Format: JPG, PNG, WEBP. Maks 5 MB.</small>
                        @error('logo')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        @if(!empty($pengaturan['logo']))
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $pengaturan['logo']) }}" alt="Logo Saat Ini" style="height: 48px;" class="border rounded p-1 bg-white">
                            </div>
                        @endif
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Foto Spanduk / Banner (Atas Beranda)</label>
                        <input type="file" name="banner" class="form-control @error('banner') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted d-block mt-1">Disarankan landscape (1920x600). Format JPG/PNG/WEBP, Maks 5 MB.</small>
                        @error('banner')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        @if(!empty($pengaturan['banner']))
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $pengaturan['banner']) }}" alt="Banner Saat Ini" style="max-height: 80px;" class="border rounded p-1 bg-white">
                            </div>
                        @endif
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Gambar "Apa itu Bidang Pemuda?"</label>
                        <input type="file" name="tentang_gambar" class="form-control @error('tentang_gambar') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted d-block mt-1">Tampil di beranda (disarankan 600x400). Format JPG/PNG/WEBP, Maks 5 MB.</small>
                        @error('tentang_gambar')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        @if(!empty($pengaturan['tentang_gambar']))
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $pengaturan['tentang_gambar']) }}" alt="Gambar Tentang Saat Ini" style="max-height: 80px;" class="border rounded p-1 bg-white">
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Tombol Simpan cepat khusus di bawah area upload foto --}}
                <div class="mt-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan Foto
                    </button>
                </div>
            </div>
        </div>

        {{-- KONTEN HALAMAN TENTANG --}}
        <div class="card mb-4">
            <div class="card-header fw-bold">Konten Halaman Tentang</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Apa itu Bidang Pemuda?</label>
                    <textarea name="tentang_apa_itu" rows="4" class="form-control">{{ old('tentang_apa_itu', $pengaturan['tentang_apa_itu'] ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tugas dan Fungsi</label>
                    <textarea name="tentang_tugas_fungsi" rows="5" class="form-control">{{ old('tentang_tugas_fungsi', $pengaturan['tentang_tugas_fungsi'] ?? '') }}</textarea>
                    <small class="text-muted">Gunakan tombol Enter untuk membuat baris baru.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Program Kepemudaan</label>
                    <textarea name="tentang_program" rows="4" class="form-control">{{ old('tentang_program', $pengaturan['tentang_program'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        {{-- KONTAK & LOKASI --}}
        <div class="card mb-4">
            <div class="card-header fw-bold">Kontak &amp; Lokasi</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control"
                               value="{{ old('alamat', $pengaturan['alamat'] ?? 'Jl. Pangeran Antasari No. 4, Banjarbaru, Kalimantan Selatan 70712') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kontak Person</label>
                        <input type="text" name="kontak_person" class="form-control"
                               value="{{ old('kontak_person', $pengaturan['kontak_person'] ?? 'Fauzi Mutaqin, SH') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="telepon" class="form-control"
                               value="{{ old('telepon', $pengaturan['telepon'] ?? '+62 822-5415-3789') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Link WhatsApp</label>
                        <input type="text" name="wa_link" class="form-control @error('wa_link') is-invalid @enderror"
                               value="{{ old('wa_link', $pengaturan['wa_link'] ?? 'https://wa.me/6282254153789') }}">
                        @error('wa_link')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $pengaturan['email'] ?? 'galeribidangpemuda@gmail.com') }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Instagram</label>
                        <input type="text" name="instagram" class="form-control"
                               value="{{ old('instagram', $pengaturan['instagram'] ?? '@galeri.pemuda') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Link Instagram</label>
                        <input type="text" name="ig_link" class="form-control @error('ig_link') is-invalid @enderror"
                               value="{{ old('ig_link', $pengaturan['ig_link'] ?? 'https://instagram.com/galeri.pemuda') }}">
                        @error('ig_link')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jam Kerja</label>
                        <input type="text" name="jam_kerja" class="form-control"
                               value="{{ old('jam_kerja', $pengaturan['jam_kerja'] ?? '08.00 - 16.30 WITA') }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- PENGATURAN FOOTER --}}
        <div class="card mb-4">
            <div class="card-header fw-bold">Pengaturan Footer</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Deskripsi Footer</label>
                    <input type="text" name="footer_deskripsi" class="form-control"
                           value="{{ old('footer_deskripsi', $pengaturan['footer_deskripsi'] ?? 'Bidang Pemuda Disporabudpar Kota Banjarbaru') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Copyright Footer</label>
                    <input type="text" name="footer_copyright" class="form-control"
                           value="{{ old('footer_copyright', $pengaturan['footer_copyright'] ?? '© 2026 Bidang Pemuda Disporabudpar Kota Banjarbaru. All rights reserved.') }}">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection