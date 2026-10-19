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

            {{-- SEARCH SEDERHANA --}}
            <form method="GET" action="{{ route('kegiatan.index') }}" class="row g-2 mb-4">
                <div class="col-md-6">
                    <input type="text" name="q" value="{{ $search }}"
                           class="form-control" placeholder="Cari kegiatan...">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('kegiatan.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            {{-- HASIL --}}
            @if ($kegiatan->isEmpty())
                <div class="alert alert-warning">
                    Tidak ada kegiatan yang cocok dengan pencarian "{{ $search }}".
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
                                <img src="{{ $k->gambar_url }}"
                                     class="card-img-top"
                                     alt="{{ $k->nama }}"
                                     style="height: 200px; object-fit: cover;">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-semibold">{{ $k->nama }}</h5>
                                    <p class="text-muted small mb-2">
                                        <i class="bi bi-calendar me-1"></i>
                                        {{ $k->tanggal->translatedFormat('d F Y') }}
                                        <br>
                                        <i class="bi bi-geo-alt me-1"></i>{{ $k->lokasi }}
                                    </p>
                                    <p class="card-text text-muted small">
                                        {{ \Illuminate\Support\Str::limit($k->deskripsi, 90) }}
                                    </p>
                                    <a href="{{ route('kegiatan.show', $k->id) }}"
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