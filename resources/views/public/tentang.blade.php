@extends('layouts.app')

@section('title', 'Tentang - Portal Pemuda Banjarbaru')

@section('content')

    {{-- HEADER HALAMAN --}}
    <section class="bg-light py-5">
        <div class="container">
            <h1 class="section-title mb-2">Tentang</h1>
            <p class="text-muted mb-0">Informasi mengenai Bidang Pemuda Disporabudpar Kota Banjarbaru dan Portal Pemuda Banjarbaru.</p>
        </div>
    </section>

    {{-- APA ITU BIDANG PEMUDA --}}
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h2 class="section-title mb-3">Apa itu Bidang Pemuda?</h2>
                    <div class="text-muted">
                        {!! nl2br(e($pengaturan['tentang_apa_itu'] ?? 'Bidang Pemuda merupakan bagian dari Dinas Kepemudaan, Olahraga, Kebudayaan dan Pariwisata (Disporabudpar) Kota Banjarbaru yang menangani urusan kepemudaan.')) !!}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- TUJUAN WEBSITE --}}
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h2 class="section-title mb-3">Tujuan Website</h2>
                    <p class="text-muted">Portal Pemuda Banjarbaru dibuat sebagai media informasi publik yang menyajikan:</p>
                    <ul class="text-muted">
                        <li>Informasi mengenai Bidang Pemuda Disporabudpar Kota Banjarbaru.</li>
                        <li>Daftar anggota kelompok pemuda binaan yang dapat diketahui publik.</li>
                        <li>Informasi kegiatan kepemudaan yang telah dan akan dilaksanakan.</li>
                        <li>Dokumentasi foto kegiatan sebagai bentuk transparansi dan publikasi.</li>
                    </ul>
                    <p class="text-muted mb-0">Website ini ditujukan untuk masyarakat umum dan tidak memerlukan pendaftaran atau login untuk mengakses informasi.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- TUGAS DAN FUNGSI --}}
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h2 class="section-title mb-3">Tugas dan Fungsi</h2>
                    
                    {{-- Kotak biru (alert) DIHAPUS, diganti dengan ini --}}
                    <div class="text-muted">
                        {!! nl2br(e($pengaturan['tentang_tugas_fungsi'] ?? 'Data tugas dan fungsi belum diisi. Silakan edit melalui panel admin.')) !!}
                    </div>
                    
                </div>
            </div>
        </div>
    </section>

    {{-- PROGRAM KEPEMUDAAN --}}
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h2 class="section-title mb-3">Program Kepemudaan</h2>
                    <div class="text-muted">
                        {!! nl2br(e($pengaturan['tentang_program'] ?? 'Bidang Pemuda menyelenggarakan berbagai program dan kegiatan kepemudaan, antara lain pelatihan keterampilan, pembinaan kelompok pemuda, kegiatan sosial, serta kegiatan olahraga dan seni.')) !!}
                    </div>
                    <p class="text-muted mb-0 mt-3">
                        Daftar program dan kegiatan yang telah dilaksanakan dapat dilihat pada halaman
                        <a href="{{ route('kegiatan.index') }}">Kegiatan</a>.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- KONTAK & LOKASI --}}
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <h2 class="section-title mb-4">Kontak & Lokasi</h2>

                    <div class="row g-4">
                        {{-- Kolom Kiri: Informasi Kontak --}}
                        <div class="col-md-5">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body p-4">
                                    <h5 class="fw-bold mb-4">
                                        <i class="bi bi-building text-primary me-2"></i>Kantor Bidang Pemuda
                                    </h5>
                                    
                                    <div class="mb-3">
                                        <strong class="text-dark d-block mb-1"><i class="bi bi-geo-alt me-2 text-muted"></i>Alamat</strong>
                                        <span class="text-muted">{{ $kontak['alamat'] }}</span>
                                    </div>

                                    <div class="mb-3">
                                        <strong class="text-dark d-block mb-1"><i class="bi bi-telephone me-2 text-muted"></i>Telepon / WhatsApp</strong>
                                        <span class="text-muted d-block">{{ $kontak['kontak_person'] }}</span>
                                        <a href="{{ $kontak['wa_link'] }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                                            {{ $kontak['telepon'] }}
                                        </a>
                                    </div>

                                    <div class="mb-3">
                                        <strong class="text-dark d-block mb-1"><i class="bi bi-envelope me-2 text-muted"></i>Email</strong>
                                        <a href="mailto:{{ $kontak['email'] }}" class="text-decoration-none">
                                            {{ $kontak['email'] }}
                                        </a>
                                    </div>

                                    <div class="mb-3">
                                        <strong class="text-dark d-block mb-1"><i class="bi bi-instagram me-2 text-muted"></i>Instagram</strong>
                                        <a href="{{ $kontak['ig_link'] }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                                            {{ $kontak['instagram'] }}
                                        </a>
                                    </div>

                                    <div class="mb-0">
                                        <strong class="text-dark d-block mb-1"><i class="bi bi-clock me-2 text-muted"></i>Jam Kerja</strong>
                                        <span class="text-muted">{{ $kontak['jam_kerja'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Kolom Kanan: Google Maps --}}
                        <div class="col-md-7">
                            <div class="card border-0 shadow-sm h-100 overflow-hidden">
                                <div class="card-body p-0">
                                    {{-- Iframe Google Maps --}}
                                    <iframe 
                                        src="https://maps.google.com/maps?q=Jl.%20Pangeran%20Antasari%20No.4,%20Banjarbaru,%20Kalimantan%20Selatan&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                                        width="100%" 
                                        height="100%" 
                                        style="border:0; min-height: 400px;" 
                                        allowfullscreen="" 
                                        loading="lazy" 
                                        referrerpolicy="no-referrer-when-downgrade">
                                    </iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="fw-bold mb-3">Ingin mengetahui kegiatan pemuda di Banjarbaru?</h2>
            <p class="mb-4">Lihat daftar kegiatan dan dokumentasi yang telah dilaksanakan.</p>
            <a href="{{ route('kegiatan.index') }}" class="btn btn-light btn-lg text-primary fw-semibold me-2 mb-2">
                Lihat Kegiatan
            </a>
            <a href="{{ route('dokumentasi.index') }}" class="btn btn-outline-light btn-lg mb-2">
                Lihat Dokumentasi
            </a>
        </div>
    </section>

@endsection