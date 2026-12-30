@extends('layouts.app')

@section('title', 'Kegiatan Pemuda - Portal Pemuda Banjarbaru')

@section('content')

    {{-- HEADER HALAMAN --}}
    <section class="bg-light py-5">
        <div class="container">
            <h1 class="section-title mb-2">Kegiatan Pemuda</h1>
            <p class="text-muted mb-0">Berbagai kegiatan kepemudaan yang dilaksanakan bersama kelompok pemuda binaan Bidang Pemuda Disporabudpar Kota Banjarbaru.</p>
        </div>
    </section>

    {{-- KONTEN --}}
    <section class="py-5">
        <div class="container">

            {{-- SEARCH & FILTER STATUS PENDAFTARAN (TANPA KATEGORI) --}}
            <form method="GET" action="{{ route('kegiatan.index') }}" class="row g-2 mb-4 align-items-center">
                <div class="col-md-5">
                    <input type="text" name="q" value="{{ $search }}"
                           class="form-control" placeholder="Cari nama atau lokasi kegiatan...">
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">Semua Status Pendaftaran</option>
                        <option value="dibuka" {{ $status === 'dibuka' ? 'selected' : '' }}>Pendaftaran Dibuka</option>
                        <option value="ditutup" {{ $status === 'ditutup' ? 'selected' : '' }}>Pendaftaran Ditutup</option>
                        <option value="tidak_aktif" {{ $status === 'tidak_aktif' ? 'selected' : '' }}>Tidak Membuka Pendaftaran</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if ($search !== '' || $status !== '')
                        <a href="{{ route('kegiatan.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            {{-- HASIL --}}
            @if ($kegiatan->isEmpty())
                <div class="alert alert-warning">
                    Tidak ada kegiatan yang cocok dengan filter yang dipilih.
                </div>
            @else
                <p class="text-muted small mb-3">
                    Menampilkan {{ $kegiatan->count() }} kegiatan
                    @if ($search !== '')
                        untuk pencarian "{{ $search }}"
                    @endif
                    .
                </p>

                <div class="row g-4">
                    @foreach ($kegiatan as $k)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="position-relative">
                                    <img src="{{ $k->gambar_url }}"
                                         class="card-img-top"
                                         alt="{{ $k->nama }}"
                                         style="height: 200px; object-fit: cover;">
                                    @if ($k->is_pendaftaran_dibuka)
                                        <span class="badge bg-success position-absolute top-0 end-0 m-2">
                                            <i class="bi bi-unlock me-1"></i>Dibuka
                                        </span>
                                    @elseif ($k->buka_pendaftaran)
                                        <span class="badge bg-secondary position-absolute top-0 end-0 m-2">
                                            <i class="bi bi-lock me-1"></i>Ditutup
                                        </span>
                                    @else
                                        <span class="badge bg-light text-dark border position-absolute top-0 end-0 m-2">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-semibold">{{ $k->nama }}</h5>
                                    <p class="text-muted small mb-2">
                                        <i class="bi bi-calendar me-1"></i>
                                        {{ $k->tanggal->translatedFormat('d F Y') }}
                                        @if ($k->lokasi)
                                            <br><i class="bi bi-geo-alt me-1"></i>{{ $k->lokasi }}
                                        @endif
                                        @if ($k->buka_pendaftaran && $k->batas_pendaftaran)
                                            <br><i class="bi bi-calendar-x me-1"></i>
                                            <strong>Batas daftar:</strong> {{ $k->batas_pendaftaran->translatedFormat('d F Y') }}
                                        @endif
                                    </p>
                                    @if ($k->deskripsi)
                                        <p class="card-text text-muted small">
                                            {{ \Illuminate\Support\Str::limit($k->deskripsi, 90) }}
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
                                                <i class="bi bi-pencil-square me-1"></i>Daftar Sekarang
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