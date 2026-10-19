@extends('layouts.app')

@section('title', 'Pendaftaran Lomba - Portal Pemuda Banjarbaru')

@section('content')

    {{-- HEADER HALAMAN --}}
    <section class="bg-light py-5">
        <div class="container">
            <h1 class="section-title mb-2">Pendaftaran Lomba</h1>
            <p class="text-muted mb-0">Daftar lomba dan kegiatan yang membuka pendaftaran, serta riwayat lomba yang telah dilaksanakan.</p>
        </div>
    </section>

    {{-- KONTEN --}}
    <section class="py-5">
        <div class="container">

            {{-- FILTER TAB --}}
            <div class="mb-4">
                <div class="btn-group" role="group" aria-label="Filter status">
                    <a href="{{ route('pendaftaran.index') }}"
                       class="btn {{ $filter === 'semua' ? 'btn-primary' : 'btn-outline-primary' }}">
                        Semua ({{ $jumlahDibuka + $jumlahDitutup }})
                    </a>
                    <a href="{{ route('pendaftaran.index', ['status' => 'dibuka']) }}"
                       class="btn {{ $filter === 'dibuka' ? 'btn-primary' : 'btn-outline-primary' }}">
                        Dibuka ({{ $jumlahDibuka }})
                    </a>
                    <a href="{{ route('pendaftaran.index', ['status' => 'ditutup']) }}"
                       class="btn {{ $filter === 'ditutup' ? 'btn-primary' : 'btn-outline-primary' }}">
                        Ditutup ({{ $jumlahDitutup }})
                    </a>
                </div>
            </div>

            {{-- HASIL --}}
            @if ($pendaftaran->isEmpty())
                <div class="alert alert-warning">
                    Tidak ada pendaftaran untuk filter ini.
                </div>
            @else
                <div class="row g-4">
                    @foreach ($pendaftaran as $p)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="position-relative">
                                    <img src="{{ $p->foto_url }}"
                                         class="card-img-top"
                                         alt="{{ $p->judul }}"
                                         style="height: 200px; object-fit: cover;">
                                    @if ($p->is_dibuka)
                                        <span class="badge bg-success position-absolute top-0 end-0 m-2">
                                            <i class="bi bi-unlock me-1"></i>Pendaftaran Dibuka
                                        </span>
                                    @else
                                        <span class="badge bg-secondary position-absolute top-0 end-0 m-2">
                                            <i class="bi bi-lock me-1"></i>Ditutup
                                        </span>
                                    @endif
                                </div>
                                <div class="card-body d-flex flex-column">
                                    @if ($p->kategori)
                                        <p class="text-primary small fw-semibold mb-1">
                                            <i class="bi bi-tag me-1"></i>{{ $p->kategori }}
                                        </p>
                                    @endif
                                    <h5 class="card-title fw-semibold">{{ $p->judul }}</h5>
                                    <p class="text-muted small mb-2">
                                        <i class="bi bi-calendar-x me-1"></i>
                                        <strong>Batas pendaftaran:</strong>
                                        {{ $p->batas_pendaftaran->translatedFormat('d F Y') }}
                                    </p>
                                    <p class="card-text text-muted small">
                                        {{ \Illuminate\Support\Str::limit($p->deskripsi, 100) }}
                                    </p>
                                    <a href="{{ route('pendaftaran.show', $p->id) }}"
                                       class="btn btn-sm btn-primary mt-auto align-self-start">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>

@endsection