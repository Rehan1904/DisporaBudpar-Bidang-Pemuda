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
             style="background-image: linear-gradient(rgba(15,23,42,0.72), rgba(15,23,42,0.72)), url('{{ $bannerUrl }}'); background-size: cover; background-position: center; min-height: 480px;">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-8">
                    <span class="badge bg-primary-subtle text-primary-emphasis mb-3 px-3 py-2">
                        <i class="bi bi-megaphone me-1"></i> Portal Pendaftaran &amp; Informasi Kepemudaan
                    </span>
                    <h1 class="display-5 fw-bold mb-3">Temukan Kegiatan &amp; Daftar Lomba Pemuda Banjarbaru</h1>
                    <p class="lead mb-4">
                        Daftar kegiatan dan lomba Bidang Pemuda Disporabudpar Kota Banjarbaru secara langsung tanpa membuat akun, lalu pantau bukti pendaftaran Anda kapan saja.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('kegiatan.index') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-calendar-event me-1"></i> Lihat Kegiatan
                        </a>
                        <a href="{{ route('cek-pendaftaran.index') }}" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-search me-1"></i> Cek Pendaftaran
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- STATISTIK SINGKAT --}}
    <section class="py-4 bg-light border-bottom">
        <div class="container">
            <div class="row g-3">
                @foreach ($statistik as $stat)
                    <div class="col-6 col-lg-3">
                        <div class="card stat-card border-0 shadow-sm h-100 text-center p-3">
                            <i class="bi {{ $stat['icon'] }} text-primary mb-1" style="font-size: 1.6rem;"></i>
                            <h2 class="h3 fw-bold text-primary mb-0">{{ $stat['angka'] }}</h2>
                            <p class="text-muted small mb-0">{{ $stat['label'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PRIORITAS 1: PENDAFTARAN SEDANG DIBUKA --}}
    <section class="py-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h2 class="section-title mb-1">Pendaftaran Sedang Dibuka</h2>
                    <p class="text-muted small mb-0">Kegiatan dan lomba yang saat ini menerima pendaftaran online langsung melalui website.</p>
                </div>
                <a href="{{ route('pendaftaran.index', ['status' => 'dibuka']) }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>

            @if ($kegiatanDibuka->isEmpty())
                <div class="card border-0 bg-light text-center p-4">
                    <p class="text-muted mb-2">Saat ini belum ada kegiatan yang sedang membuka pendaftaran online.</p>
                    <div>
                        <a href="{{ route('kegiatan.index') }}" class="btn btn-sm btn-outline-primary">
                            Lihat Arsip &amp; Daftar Kegiatan
                        </a>
                    </div>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($kegiatanDibuka as $k)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="position-relative">
                                    <img src="{{ $k->gambar_url }}" class="card-img-top" alt="{{ $k->nama }}" style="height: 190px; object-fit: cover;">
                                    <span class="badge bg-success position-absolute top-0 end-0 m-2">
                                        <i class="bi bi-unlock me-1"></i>Dibuka
                                    </span>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-semibold">{{ $k->nama }}</h5>
                                    <p class="text-muted small mb-2">
                                        <i class="bi bi-calendar-event me-1"></i>{{ $k->tanggal->translatedFormat('d F Y') }}
                                        @if ($k->lokasi)
                                            <br><i class="bi bi-geo-alt me-1"></i>{{ $k->lokasi }}
                                        @endif
                                    </p>
                                    <div class="small mb-3 p-2 rounded bg-light border">
                                        <i class="bi bi-calendar-x text-danger me-1"></i>
                                        <strong>Batas Daftar:</strong> {{ $k->batas_pendaftaran->translatedFormat('d F Y') }}
                                        @if ($k->sisa_hari_pendaftaran === 0)
                                            <span class="badge bg-danger ms-1">Hari Terakhir</span>
                                        @elseif ($k->sisa_hari_pendaftaran > 0 && $k->sisa_hari_pendaftaran <= 7)
                                            <span class="badge bg-warning text-dark ms-1">{{ $k->sisa_hari_pendaftaran }} hari lagi</span>
                                        @endif
                                    </div>
                                    <div class="d-flex gap-2 mt-auto">
                                        <a href="{{ route('kegiatan.show', $k->id) }}" class="btn btn-sm btn-outline-primary flex-fill">Detail</a>
                                        <a href="{{ route('kegiatan.daftar', $k->id) }}" class="btn btn-sm btn-primary flex-fill">
                                            <i class="bi bi-pencil-square me-1"></i>Daftar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- PANDUAN SINGKAT CARA MENDAFTAR --}}
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center mb-2">Cara Mendaftar Kegiatan &amp; Lomba</h2>
            <p class="text-muted text-center small mb-4">Cukup 4 langkah mudah tanpa perlu membuat akun.</p>
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 text-center p-3">
                        <div class="fw-bold text-primary fs-4 mb-1">1</div>
                        <h6 class="fw-semibold mb-1">Pilih Kegiatan</h6>
                        <p class="small text-muted mb-0">Cari lomba atau kegiatan berstatus <strong>Dibuka</strong> dan baca detailnya.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 text-center p-3">
                        <div class="fw-bold text-primary fs-4 mb-1">2</div>
                        <h6 class="fw-semibold mb-1">Isi Formulir</h6>
                        <p class="small text-muted mb-0">Pilih pendaftaran <strong>Individu</strong> atau <strong>Beregu</strong> sesuai kebutuhan.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 text-center p-3">
                        <div class="fw-bold text-primary fs-4 mb-1">3</div>
                        <h6 class="fw-semibold mb-1">Simpan Kode REG</h6>
                        <p class="small text-muted mb-0">Salin atau cetak kode registrasi masing-masing peserta setelah terkirim.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 text-center p-3">
                        <div class="fw-bold text-primary fs-4 mb-1">4</div>
                        <h6 class="fw-semibold mb-1">Cek Status</h6>
                        <p class="small text-muted mb-0">Buka menu <a href="{{ route('cek-pendaftaran.index') }}">Cek Pendaftaran</a> dengan kode REG &amp; nomor HP.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- KEGIATAN AKAN DATANG / TERBARU --}}
    <section class="py-5">
        <div class="container">
            @php
                $tampilAkanDatang = $kegiatanAkanDatang->isNotEmpty();
                $listKegiatan = $tampilAkanDatang ? $kegiatanAkanDatang : $kegiatanTerbaru;
            @endphp
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h2 class="section-title mb-0">{{ $tampilAkanDatang ? 'Kegiatan Akan Datang' : 'Kegiatan Terbaru' }}</h2>
                <a href="{{ route('kegiatan.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua Kegiatan</a>
            </div>
            <div class="row g-4">
                @foreach ($listKegiatan as $kegiatan)
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="position-relative">
                                <img src="{{ $kegiatan->gambar_url }}" class="card-img-top" alt="{{ $kegiatan->nama }}" style="height: 190px; object-fit: cover;">
                                @if ($kegiatan->is_pendaftaran_dibuka)
                                    <span class="badge bg-success position-absolute top-0 end-0 m-2">Dibuka</span>
                                @elseif ($kegiatan->buka_pendaftaran)
                                    <span class="badge bg-secondary position-absolute top-0 end-0 m-2">Ditutup</span>
                                @endif
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-semibold">{{ $kegiatan->nama }}</h5>
                                <p class="text-muted small mb-2">
                                    <i class="bi bi-calendar me-1"></i>{{ $kegiatan->tanggal->translatedFormat('d F Y') }}
                                    @if ($kegiatan->lokasi)
                                        <br><i class="bi bi-geo-alt me-1"></i>{{ $kegiatan->lokasi }}
                                    @endif
                                </p>
                                <p class="card-text text-muted small">{{ \Illuminate\Support\Str::limit($kegiatan->deskripsi, 80) }}</p>
                                <a href="{{ route('kegiatan.show', $kegiatan->id) }}" class="btn btn-sm btn-primary mt-auto align-self-start">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- BAGIAN PENDUKUNG: TENTANG BIDANG PEMUDA --}}
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="section-title mb-3">Apa itu Bidang Pemuda?</h2>
                    <div class="text-muted">
                        {!! nl2br(e($homeSetting['tentang_apa_itu'] ?? 'Bidang Pemuda merupakan bagian dari Dinas Kepemudaan, Olahraga, Kebudayaan dan Pariwisata (Disporabudpar) Kota Banjarbaru yang menangani urusan kepemudaan. Bidang ini berperan dalam pembinaan, pengembangan, dan fasilitasi kegiatan pemuda di Kota Banjarbaru.')) !!}
                    </div>
                    <p class="text-muted mt-3">Informasi lebih lanjut mengenai tugas, fungsi, dan program kepemudaan dapat dilihat pada halaman Tentang.</p>
                    <a href="{{ route('tentang.index') }}" class="btn btn-outline-primary">Selengkapnya</a>
                </div>
                <div class="col-lg-6">
                    <img src="{{ $tentangGambarUrl }}" alt="Bidang Pemuda" class="img-fluid rounded shadow-sm">
                </div>
            </div>
        </div>
    </section>

    {{-- BAGIAN PENDUKUNG: DAFTAR ANGGOTA --}}
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Anggota Bidang Pemuda</h2>
                <a href="{{ route('anggota.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>

            <div class="row g-4">
                @foreach ($anggotaPreview as $org)
                    <div class="col-6 col-md-3">
                        <div class="card h-100 border-0 shadow-sm text-center p-3">
                            <img src="{{ $org->foto_url }}" alt="Foto {{ $org->nama }}" class="mx-auto mb-3 rounded-circle" style="width: 90px; height: 90px; object-fit: cover;">
                            <h6 class="fw-semibold mb-1">{{ $org->nama }}</h6>
                            <p class="text-muted small mb-2">{{ $org->jabatan }}</p>
                            <span class="badge bg-success-subtle text-success-emphasis align-self-center">{{ $org->status }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- BAGIAN PENDUKUNG: DOKUMENTASI TERBARU --}}
    <section class="py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Dokumentasi Terbaru</h2>
                <a href="{{ route('dokumentasi.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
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
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="fw-bold mb-3">Siap berpartisipasi dalam kegiatan pemuda Kota Banjarbaru?</h2>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('pendaftaran.index', ['status' => 'dibuka']) }}" class="btn btn-light btn-lg text-primary fw-semibold">
                    Daftar Sekarang
                </a>
                <a href="{{ route('cek-pendaftaran.index') }}" class="btn btn-outline-light btn-lg">
                    Cek Pendaftaran
                </a>
            </div>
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