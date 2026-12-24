@extends('layouts.app')

@section('title', $pendaftaran->judul . ' - Portal Pemuda Banjarbaru')

@section('content')

    {{-- BREADCRUMB --}}
    <section class="bg-light">
        <div class="container py-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('pendaftaran.index') }}">Pendaftaran</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($pendaftaran->judul, 40) }}</li>
                </ol>
            </nav>
        </div>
    </section>

    {{-- FOTO UTAMA --}}
    <section class="py-4">
        <div class="container">
            <img src="{{ $pendaftaran->foto_url }}"
                 alt="{{ $pendaftaran->judul }}"
                 class="img-fluid rounded shadow-sm w-100 mb-4"
                 style="max-height: 480px; object-fit: cover;">
        </div>
    </section>

    {{-- INFORMASI --}}
    <section class="pb-5">
        <div class="container">
            <div class="row g-4">
                {{-- Kolom kiri --}}
                <div class="col-lg-8">
                    @if ($pendaftaran->kategori)
                        <span class="badge bg-primary-subtle text-primary-emphasis mb-2">
                            <i class="bi bi-tag me-1"></i>{{ $pendaftaran->kategori }}
                        </span>
                    @endif

                    <h1 class="section-title mb-3">{{ $pendaftaran->judul }}</h1>

                    <p class="text-muted mb-4">{{ $pendaftaran->deskripsi }}</p>

                    {{-- INFO TAMBAHAN --}}
                    <div class="row g-3">
                        @if ($pendaftaran->penyelenggara)
                            <div class="col-sm-6">
                                <div class="card border-0 bg-light h-100">
                                    <div class="card-body py-3">
                                        <small class="text-muted d-block mb-1"><i class="bi bi-person-badge me-1"></i>Penyelenggara</small>
                                        <span class="fw-semibold">{{ $pendaftaran->penyelenggara }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($pendaftaran->lokasi)
                            <div class="col-sm-6">
                                <div class="card border-0 bg-light h-100">
                                    <div class="card-body py-3">
                                        <small class="text-muted d-block mb-1"><i class="bi bi-geo-alt me-1"></i>Lokasi</small>
                                        <span class="fw-semibold">{{ $pendaftaran->lokasi }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($pendaftaran->tanggal_lomba)
                            <div class="col-sm-6">
                                <div class="card border-0 bg-light h-100">
                                    <div class="card-body py-3">
                                        <small class="text-muted d-block mb-1"><i class="bi bi-calendar-event me-1"></i>Tanggal Lomba</small>
                                        <span class="fw-semibold">{{ $pendaftaran->tanggal_lomba->translatedFormat('d F Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="col-sm-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body py-3">
                                    <small class="text-muted d-block mb-1"><i class="bi bi-calendar-x me-1"></i>Batas Pendaftaran</small>
                                    <span class="fw-semibold">{{ $pendaftaran->batas_pendaftaran->translatedFormat('d F Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kolom kanan: CTA --}}
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center p-4">

                            @if ($pendaftaran->is_dibuka)
                                {{-- PENDAFTARAN DIBUKA --}}
                                <span class="badge bg-success mb-3">
                                    <i class="bi bi-unlock me-1"></i>Pendaftaran Dibuka
                                </span>

                                <h5 class="fw-bold mb-2">Ayo Daftar Sekarang!</h5>

                                @if ($pendaftaran->sisa_hari === 0)
                                    <p class="text-danger small fw-semibold mb-3">
                                        <i class="bi bi-exclamation-triangle me-1"></i>Hari terakhir pendaftaran!
                                    </p>
                                @elseif ($pendaftaran->sisa_hari === 1)
                                    <p class="text-warning small fw-semibold mb-3">
                                        <i class="bi bi-clock me-1"></i>Tersisa 1 hari lagi
                                    </p>
                                @else
                                    <p class="text-muted small mb-3">
                                        Tersisa {{ $pendaftaran->sisa_hari }} hari lagi
                                    </p>
                                @endif

                                <a href="{{ $pendaftaran->link_pendaftaran }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-primary btn-lg w-100">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Daftar Sekarang
                                </a>

                                <p class="text-muted small mt-3 mb-0">
                                    <i class="bi bi-info-circle me-1"></i>Link akan terbuka di tab baru.
                                </p>
                            @else
                                {{-- PENDAFTARAN DITUTUP --}}
                                <span class="badge bg-secondary mb-3">
                                    <i class="bi bi-lock me-1"></i>Pendaftaran Ditutup
                                </span>

                                <h5 class="fw-bold mb-2">Pendaftaran Telah Berakhir</h5>

                                <p class="text-muted small mb-3">
                                    Batas pendaftaran untuk lomba ini telah berakhir pada
                                    <strong>{{ $pendaftaran->batas_pendaftaran->translatedFormat('d F Y') }}</strong>.
                                </p>

                                <div class="alert alert-light border small text-start mb-0">
                                    <i class="bi bi-archive me-1"></i>
                                    Entri ini disimpan sebagai riwayat lomba. Untuk informasi lebih lanjut, silakan hubungi penyelenggara.
                                </div>
                            @endif

                        </div>
                    </div>

                    <a href="{{ route('pendaftaran.index') }}" class="btn btn-outline-primary w-100 mt-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pendaftaran
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- PENDAFTARAN LAINNYA --}}
    @if ($lainnya->isNotEmpty())
        <section class="py-5 bg-light">
            <div class="container">
                <h3 class="section-title mb-4">Pendaftaran Lainnya</h3>
                <div class="row g-4">
                    @foreach ($lainnya as $p)
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="position-relative">
                                    <img src="{{ $p->foto_url }}"
                                         class="card-img-top"
                                         alt="{{ $p->judul }}"
                                         style="height: 160px; object-fit: cover;">
                                    @if ($p->is_dibuka)
                                        <span class="badge bg-success position-absolute top-0 end-0 m-2 small">Dibuka</span>
                                    @else
                                        <span class="badge bg-secondary position-absolute top-0 end-0 m-2 small">Ditutup</span>
                                    @endif
                                </div>
                                <div class="card-body">
                                    <h6 class="fw-semibold mb-2">{{ $p->judul }}</h6>
                                    <p class="text-muted small mb-2">
                                        <i class="bi bi-calendar-x me-1"></i>
                                        {{ $p->batas_pendaftaran->translatedFormat('d F Y') }}
                                    </p>
                                    <a href="{{ route('pendaftaran.show', $p->id) }}"
                                       class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection