@extends('layouts.app')

@section('title', 'Daftar Anggota - Portal Pemuda Banjarbaru')

@section('content')

    {{-- HEADER HALAMAN --}}
    <section class="bg-light py-5">
        <div class="container">
            <h1 class="section-title mb-2">Daftar Anggota</h1>
            <p class="text-muted mb-0">Kenali anggota kelompok pemuda binaan Bidang Pemuda Disporabudpar Kota Banjarbaru.</p>
        </div>
    </section>

    {{-- KONTEN --}}
    <section class="py-5">
        <div class="container">

            {{-- SEARCH SEDERHANA --}}
            <form method="GET" action="{{ route('anggota.index') }}" class="row g-2 mb-4">
                <div class="col-md-6">
                    <input type="text" name="q" value="{{ $search }}"
                           class="form-control" placeholder="Cari nama anggota...">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            {{-- HASIL --}}
            @if ($anggota->isEmpty())
                <div class="alert alert-warning">
                    Tidak ada anggota yang cocok dengan pencarian "{{ $search }}".
                </div>
            @else
                <p class="text-muted small mb-3">
                    Menampilkan {{ $anggota->count() }} anggota
                    @if ($search !== '')
                        untuk pencarian "{{ $search }}"
                    @endif
                    .
                </p>

                <div class="row g-4">
                    @foreach ($anggota as $a)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card h-100 border-0 shadow-sm text-center p-3">
                                <img src="{{ $a->foto_url }}" alt="Foto {{ $a->nama }}"
                                     class="mx-auto mb-3 rounded-circle"
                                     style="width: 100px; height: 100px; object-fit: cover;">
                                <h6 class="fw-semibold mb-1">{{ $a->nama }}</h6>
                                <p class="text-muted small mb-2">{{ $a->jabatan }}</p>
                                @if ($a->status === 'Aktif')
                                    <span class="badge bg-success-subtle text-success-emphasis align-self-center">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis align-self-center">{{ $a->status }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>

@endsection