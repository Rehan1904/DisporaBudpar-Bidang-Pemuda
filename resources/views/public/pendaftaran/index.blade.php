@extends('layouts.app')

@section('title', 'Pendaftaran Kegiatan & Lomba - Portal Pemuda Banjarbaru')

@section('content')

    {{-- HEADER HALAMAN --}}
    <section class="bg-light py-5">
        <div class="container">
            <h1 class="section-title mb-2">Pendaftaran Kegiatan &amp; Lomba</h1>
            <p class="text-muted mb-0">
                Daftar kegiatan dan lomba Bidang Pemuda yang membuka pendaftaran online langsung melalui website ini.
            </p>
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
                <div class="alert alert-info border-0 shadow-sm">
                    <i class="bi bi-info-circle me-1"></i>
                    Saat ini belum ada kegiatan yang membuka pendaftaran untuk filter yang dipilih.
                    Anda tetap dapat melihat seluruh informasi kegiatan pada halaman <a href="{{ route('kegiatan.index') }}">Kegiatan</a>.
                </div>
            @else
                <div class="row g-4">
                    @foreach ($pendaftaran as $k)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="position-relative">
                                    <img src="{{ $k->gambar_url }}"
                                         class="card-img-top"
                                         alt="{{ $k->nama }}"
                                         style="height: 200px; object-fit: cover;">
                                    @if ($k->is_pendaftaran_dibuka)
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
                                    <h5 class="card-title fw-semibold">{{ $k->nama }}</h5>
                                    <p class="text-muted small mb-2">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        <strong>Kegiatan:</strong> {{ $k->tanggal->translatedFormat('d F Y') }}
                                        <br>
                                        <i class="bi bi-calendar-x me-1"></i>
                                        <strong>Batas daftar:</strong>
                                        {{ $k->batas_pendaftaran ? $k->batas_pendaftaran->translatedFormat('d F Y') : 'Belum ditentukan' }}
                                    </p>
                                    @if ($k->deskripsi)
                                        <p class="card-text text-muted small">
                                            {{ \Illuminate\Support\Str::limit($k->deskripsi, 100) }}
                                        </p>
                                    @endif
                                    <div class="d-flex flex-wrap gap-2 mt-auto">
                                        <a href="{{ route('kegiatan.show', $k->id) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Lihat Detail
                                        </a>
                                        @if ($k->is_pendaftaran_dibuka)
                                            <a href="{{ route('kegiatan.daftar', $k->id) }}"
                                               class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil-square me-1"></i> Daftar
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>

@endsection