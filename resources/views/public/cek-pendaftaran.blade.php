@extends('layouts.app')

@section('title', 'Cek Pendaftaran - Portal Pemuda Banjarbaru')

@push('styles')
<style>
    @media print {
        nav, footer, .no-print {
            display: none !important;
        }
        body {
            background: #fff !important;
        }
        .print-card {
            box-shadow: none !important;
            border: 1px solid #333 !important;
        }
    }
</style>
@endpush

@section('content')

    <section class="bg-light py-5 no-print">
        <div class="container">
            <h1 class="section-title mb-2">Cek Pendaftaran</h1>
            <p class="text-muted mb-0">
                Masukkan kode registrasi dan nomor HP yang digunakan saat mendaftar untuk melihat kembali bukti pendaftaran Anda.
            </p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">

                    {{-- HASIL PENCARIAN --}}
                    @if (session('cek_hasil'))
                        @php $hasil = session('cek_hasil'); @endphp
                        <div class="card border-success shadow-sm mb-4 print-card">
                            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                                <span class="fw-bold"><i class="bi bi-check-circle me-1"></i> Bukti Pendaftaran Ditemukan</span>
                                <span class="badge bg-white text-success">{{ $hasil['kode'] }}</span>
                            </div>
                            <div class="card-body p-4">
                                <table class="table table-borderless table-sm mb-3">
                                    <tbody>
                                        <tr>
                                            <th class="text-muted" style="width: 190px;">Kode Registrasi</th>
                                            <td class="fw-bold text-primary fs-5" id="hasilKode">{{ $hasil['kode'] }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Nama Peserta</th>
                                            <td class="fw-semibold">{{ $hasil['nama'] }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Kegiatan / Lomba</th>
                                            <td>{{ $hasil['kegiatan'] }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Tanggal Kegiatan</th>
                                            <td>{{ $hasil['tanggal_kegiatan'] }}</td>
                                        </tr>
                                        @if (!empty($hasil['nama_tim']))
                                            <tr>
                                                <th class="text-muted">Nama Tim</th>
                                                <td>{{ $hasil['nama_tim'] }}</td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <th class="text-muted">Waktu Pendaftaran</th>
                                            <td>{{ $hasil['waktu_daftar'] }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Status Kehadiran</th>
                                            <td>
                                                @php
                                                    $badgeClass = match ($hasil['status_kehadiran']) {
                                                        'Hadir'       => 'bg-success-subtle text-success-emphasis',
                                                        'Tidak Hadir' => 'bg-danger-subtle text-danger-emphasis',
                                                        default       => 'bg-secondary-subtle text-secondary-emphasis',
                                                    };
                                                @endphp
                                                <span class="badge {{ $badgeClass }}">{{ $hasil['status_kehadiran'] }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <div class="d-flex flex-wrap gap-2 no-print">
                                    <button type="button" class="btn btn-outline-primary btn-sm" id="btnSalinHasil"
                                            data-kode="{{ $hasil['kode'] }}">
                                        <i class="bi bi-clipboard me-1"></i> Salin Kode
                                    </button>
                                    <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
                                        <i class="bi bi-printer me-1"></i> Cetak / Simpan Bukti
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (session('cek_error'))
                        <div class="alert alert-danger no-print" role="alert">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ session('cek_error') }}
                        </div>
                    @endif

                    {{-- FORM PENCARIAN (POST AGAR NO HP TIDAK MUNCUL DI URL) --}}
                    <div class="card border-0 shadow-sm no-print">
                        <div class="card-body p-4">
                            <h2 class="h5 fw-bold mb-3">Cari Bukti Pendaftaran</h2>
                            <form method="POST" action="{{ route('cek-pendaftaran.cari') }}" novalidate>
                                @csrf

                                <div class="mb-3">
                                    <label for="kode_registrasi" class="form-label fw-semibold">
                                        Kode Registrasi <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="kode_registrasi" id="kode_registrasi"
                                           value="{{ old('kode_registrasi') }}"
                                           class="form-control @error('kode_registrasi') is-invalid @enderror"
                                           placeholder="Contoh: REG-0001" required>
                                    @error('kode_registrasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="no_hp" class="form-label fw-semibold">
                                        Nomor HP saat Mendaftar <span class="text-danger">*</span>
                                    </label>
                                    <input type="tel" name="no_hp" id="no_hp"
                                           class="form-control @error('no_hp') is-invalid @enderror"
                                           placeholder="Contoh: 081234567890" required autocomplete="off">
                                    @error('no_hp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        Pencarian dilakukan secara aman melalui POST sehingga nomor HP tidak tampil di alamat URL.
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search me-1"></i> Cek Status Pendaftaran
                                </button>
                            </form>

                            <div class="small text-muted mt-3">
                                <i class="bi bi-shield-lock me-1"></i>
                                Untuk melindungi privasi, data hanya ditampilkan jika kombinasi kode registrasi dan nomor HP cocok.
                            </div>

                            <hr class="my-3">

                            <div class="text-center">
                                <a class="small fw-semibold text-decoration-none"
                                   data-bs-toggle="collapse" href="#bantuanLupaKode"
                                   role="button" aria-expanded="false" aria-controls="bantuanLupaKode">
                                    <i class="bi bi-question-circle me-1"></i>Lupa Kode Registrasi?
                                </a>
                            </div>

                            <div class="collapse mt-3" id="bantuanLupaKode">
                                <div class="border rounded bg-light p-3 small">
                                    <p class="fw-semibold mb-1">Bantuan Pemulihan Kode Registrasi</p>
                                    <p class="text-muted mb-3">
                                        Saat ini portal belum menggunakan verifikasi OTP otomatis. Jika Anda lupa kode registrasi <code>REG-xxxx</code>,
                                        silakan hubungi petugas Bidang Pemuda untuk meminta bantuan pengecekan setelah verifikasi identitas secara manual.
                                    </p>
                                    @if (!empty($waBantuanUrl))
                                        <a href="{{ $waBantuanUrl }}"
                                           target="_blank" rel="noopener noreferrer"
                                           class="btn btn-success btn-sm w-100">
                                            <i class="bi bi-whatsapp me-1"></i> Hubungi Operator via WhatsApp
                                        </a>
                                        <div class="text-muted mt-2" style="font-size: 0.78rem;">
                                            Pesan akan terbuka otomatis dengan template umum. Silakan isi nama dan nama kegiatan/lomba Anda sendiri sebelum mengirim.
                                        </div>
                                    @else
                                        <div class="text-muted">
                                            Tautan WhatsApp operator belum diatur. Silakan hubungi kantor Bidang Pemuda Disporabudpar Kota Banjarbaru melalui informasi pada halaman <a href="{{ route('tentang.index') }}">Tentang</a>.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var btn = document.getElementById('btnSalinHasil');
        if (btn) {
            btn.addEventListener('click', function () {
                var kode = btn.getAttribute('data-kode');
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(kode).then(function () {
                        var asli = btn.innerHTML;
                        btn.innerHTML = '<i class="bi bi-check-lg me-1"></i> Tersalin!';
                        setTimeout(function () { btn.innerHTML = asli; }, 2000);
                    });
                } else {
                    window.prompt('Salin kode registrasi:', kode);
                }
            });
        }
    });
</script>
@endpush
