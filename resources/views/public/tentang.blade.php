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
                    <p class="text-muted">
                        Bidang Pemuda merupakan bagian dari Dinas Kepemudaan, Olahraga, Kebudayaan dan Pariwisata (Disporabudpar) Kota Banjarbaru yang menangani urusan kepemudaan. Bidang ini berperan dalam pembinaan, pengembangan, dan fasilitasi kegiatan pemuda di Kota Banjarbaru.
                    </p>
                    <p class="text-muted mb-0">
                        <em>Catatan: penjelasan lengkap mengenai profil, tugas, dan fungsi Bidang Pemuda akan diisi oleh staf Disporabudpar pada tahap penyuntingan akhir.</em>
                    </p>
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
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Bagian ini akan diisi dengan uraian tugas dan fungsi resmi Bidang Pemuda Disporabudpar Kota Banjarbaru. Silakan lengkapi melalui panel admin atau langsung pada berkas tampilan ini setelah data resmi tersedia.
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
                    <p class="text-muted">
                        Bidang Pemuda menyelenggarakan berbagai program dan kegiatan kepemudaan, antara lain pelatihan keterampilan, pembinaan kelompok pemuda, kegiatan sosial, serta kegiatan olahraga dan seni.
                    </p>
                    <p class="text-muted mb-0">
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
                <div class="col-lg-8 mx-auto">
                    <h2 class="section-title mb-4">Kontak & Lokasi</h2>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <h5 class="fw-bold mb-3">
                                        <i class="bi bi-building text-primary me-2"></i>Kantor
                                    </h5>
                                    <ul class="list-unstyled mb-0 small text-muted">
                                        <li class="mb-3">
                                            <strong class="text-dark d-block mb-1">Alamat</strong>
                                            {{ $kontak['alamat'] }}
                                        </li>
                                        <li class="mb-3">
                                            <strong class="text-dark d-block mb-1">Telepon</strong>
                                            {{ $kontak['telepon'] }}
                                        </li>
                                        <li class="mb-3">
                                            <strong class="text-dark d-block mb-1">Email</strong>
                                            {{ $kontak['email'] }}
                                        </li>
                                        <li class="mb-0">
                                            <strong class="text-dark d-block mb-1">Jam Kerja</strong>
                                            {{ $kontak['jam_kerja'] }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="fw-bold mb-3">
                                        <i class="bi bi-geo-alt text-primary me-2"></i>Lokasi
                                    </h5>
                                    <p class="text-muted small">
                                        Peta lokasi kantor akan ditampilkan di sini setelah alamat resmi tersedia.
                                    </p>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center flex-grow-1"
                                         style="min-height: 180px;">
                                        <div class="text-center text-muted small">
                                            <i class="bi bi-map" style="font-size: 2rem;"></i>
                                            <p class="mb-0 mt-2">Peta placeholder</p>
                                        </div>
                                    </div>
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