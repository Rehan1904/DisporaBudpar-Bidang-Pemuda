@extends('layouts.app')

@section('title', 'Beranda - Portal Pemuda Banjarbaru')

@section('content')
        @php
        $homeSetting = \App\Models\Pengaturan::pluck('value', 'key')->toArray();

        $bannerPath = $homeSetting['banner'] ?? null;
        $bannerUrl  = ($bannerPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($bannerPath))
            ? asset('storage/' . $bannerPath)
            : 'https://placehold.co/1600x900/1e3a8a/ffffff?text=Banjarbaru';

        $tentangGambarPath = $homeSetting['tentang_gambar'] ?? null;
        $tentangGambarUrl  = ($tentangGambarPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($tentangGambarPath))
            ? asset('storage/' . $tentangGambarPath)
            : 'https://placehold.co/600x400/e2e8f0/1e3a8a?text=Bidang+Pemuda';
    @endphp

    {{-- HERO --}}
    <section class="hero text-white d-flex align-items-center"
             style="background-image: linear-gradient(rgba(15,23,42,0.65), rgba(15,23,42,0.65)), url('{{ $bannerUrl }}'); background-size: cover; background-position: center; min-height: 500px;">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-3">Pemuda Banjarbaru Berkarya, Berdaya, dan Berkontribusi</h1>
                    <p class="lead mb-4">Portal informasi Bidang Pemuda Disporabudpar Kota Banjarbaru yang menyajikan informasi anggota, kegiatan, dan dokumentasi kepemudaan.</p>
                    <a href="{{ url('/kegiatan') }}" class="btn btn-primary btn-lg me-2 mb-2">
                        <i class="bi bi-calendar-event me-1"></i> Lihat Kegiatan
                    </a>
                    <a href="{{ route('anggota.index') }}" class="btn btn-outline-light btn-lg mb-2">
                        <i class="bi bi-people me-1"></i> Lihat Anggota
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4 justify-content-center">
                @foreach ($statistik as $stat)
                    <div class="col-12 col-md-4">
                        <div class="card stat-card border-0 shadow-sm h-100 text-center p-4">
                            <i class="bi {{ $stat['icon'] }} text-primary mb-2" style="font-size: 2rem;"></i>
                            <h2 class="fw-bold text-primary mb-1">{{ $stat['angka'] }}</h2>
                            <p class="text-muted mb-0">{{ $stat['label'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- TENTANG BIDANG PEMUDA --}}
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="section-title mb-3">Apa itu Bidang Pemuda?</h2>
                    <div class="text-muted">
                        {!! nl2br(e($homeSetting['tentang_apa_itu'] ?? 'Bidang Pemuda merupakan bagian dari Dinas Kepemudaan, Olahraga, Kebudayaan dan Pariwisata (Disporabudpar) Kota Banjarbaru yang menangani urusan kepemudaan. Bidang ini berperan dalam pembinaan, pengembangan, dan fasilitasi kegiatan pemuda di Kota Banjarbaru.')) !!}
                    </div>
                    <p class="text-muted mt-3">Informasi lebih lanjut mengenai tugas, fungsi, dan program kepemudaan dapat dilihat pada halaman Tentang.</p>
                    <a href="{{ url('/tentang') }}" class="btn btn-outline-primary">Selengkapnya</a>
                </div>
                                <div class="col-lg-6">
                    <img src="{{ $tentangGambarUrl }}" alt="Bidang Pemuda" class="img-fluid rounded shadow-sm">
                </div>
            </div>
        </div>
    </section>

    {{-- KEGIATAN TERBARU --}}
    <section class="py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Kegiatan Terbaru</h2>
                <a href="{{ url('/kegiatan') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="row g-4">
                @foreach ($kegiatanTerbaru as $kegiatan)
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <img src="{{ $kegiatan->gambar_url }}" class="card-img-top" alt="{{ $kegiatan->nama }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title fw-semibold">{{ $kegiatan->nama }}</h5>
                                <p class="text-muted small mb-2">
                                    <i class="bi bi-calendar me-1"></i>{{ $kegiatan->tanggal->translatedFormat('d F Y') }}
                                    <br>
                                    <i class="bi bi-geo-alt me-1"></i>{{ $kegiatan->lokasi }}
                                </p>
                                <p class="card-text text-muted small">{{ \Illuminate\Support\Str::limit($kegiatan->deskripsi, 80) }}</p>
                                <a href="{{ url('/kegiatan/' . $kegiatan->id) }}" class="btn btn-sm btn-primary">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ url('/kegiatan') }}" class="btn btn-primary">Lihat Semua Kegiatan</a>
            </div>
        </div>
    </section>

    {{-- DAFTAR ANGGOTA --}}
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Daftar Anggota</h2>
                <a href="{{ route('anggota.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <p class="text-muted mb-4">Anggota kelompok pemuda binaan Bidang Pemuda Disporabudpar Kota Banjarbaru.</p>

            <div class="row g-4">
                @foreach ($anggotaPreview as $org)
                    <div class="col-md-3 col-sm-6">
                        <div class="card h-100 border-0 shadow-sm text-center p-3">
                            <img src="{{ $org->foto_url }}" alt="Foto {{ $org->nama }}" class="mx-auto mb-3 rounded-circle" style="width: 90px; height: 90px; object-fit: cover;">
                            <h6 class="fw-semibold mb-1">{{ $org->nama }}</h6>
                            <p class="text-muted small mb-2">{{ $org->jabatan }}</p>
                            <span class="badge bg-success-subtle text-success-emphasis align-self-center">{{ $org->status }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('anggota.index') }}" class="btn btn-primary">Lihat Semua Anggota</a>
            </div>
        </div>
    </section>

    {{-- DOKUMENTASI TERBARU --}}
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title mb-4">Dokumentasi Terbaru</h2>
            <div class="row g-3">
                @foreach ($dokumentasi as $dok)
                    <div class="col-6 col-md-4">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#modalDokumentasi" data-img="{{ $dok->gambar_url }}">
                            <img src="{{ $dok->gambar_url }}" alt="{{ $dok->nama }}" class="img-fluid rounded shadow-sm w-100" style="height: 180px; object-fit: cover;">
                        </a>
                        <p class="small text-muted mt-2 mb-0">
                            {{ $dok->nama }}
                            @if ($dok->tanggal)
                                — {{ $dok->tanggal->translatedFormat('d M Y') }}
                            @endif
                        </p>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ url('/dokumentasi') }}" class="btn btn-outline-primary">Lihat Semua Dokumentasi</a>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="fw-bold mb-3">Kenali lebih dekat kegiatan dan anggota kelompok pemuda di Kota Banjarbaru.</h2>
            <a href="{{ url('/kegiatan') }}" class="btn btn-light btn-lg text-primary fw-semibold">Jelajahi Kegiatan</a>
        </div>
    </section>

    {{-- MODAL DOKUMENTASI --}}
    <div class="modal fade" id="modalDokumentasi" tabindex="-1" aria-labelledby="modalDokumentasiLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDokumentasiLabel">Dokumentasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalDokumentasiImg" src="" class="img-fluid rounded" alt="Dokumentasi">
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalDokumentasi = document.getElementById('modalDokumentasi');
        if (modalDokumentasi) {
            modalDokumentasi.addEventListener('show.bs.modal', function (event) {
                var trigger = event.relatedTarget;
                var imgSrc = trigger.getAttribute('data-img');
                modalDokumentasi.querySelector('#modalDokumentasiImg').src = imgSrc;
            });
        }
    });
</script>
@endpush