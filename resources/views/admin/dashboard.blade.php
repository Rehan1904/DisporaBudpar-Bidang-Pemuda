@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    <div class="mb-4">
        <h2 class="h4 fw-bold mb-1">Selamat datang, {{ auth()->user()->name }}</h2>
        <p class="text-muted mb-0">Berikut ringkasan data Portal Pemuda Banjarbaru.</p>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">
        @foreach ($statistik as $stat)
            <div class="col-6 col-lg-3">
                <a href="{{ $stat['url'] }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted small mb-1">{{ $stat['label'] }}</p>
                                    <h2 class="fw-bold text-{{ $stat['warna'] }} mb-0">{{ $stat['jumlah'] }}</h2>
                                </div>
                                <div class="admin-stat-icon bg-{{ $stat['warna'] }}-subtle text-{{ $stat['warna'] }}-emphasis">
                                    <i class="bi {{ $stat['icon'] }}"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- STATUS PENDAFTARAN --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1"><i class="bi bi-unlock me-1"></i>Pendaftaran Dibuka</p>
                        <h3 class="fw-bold text-success mb-0">{{ $pendaftaranDibuka }}</h3>
                    </div>
                    <i class="bi bi-unlock text-success" style="font-size: 2.5rem; opacity: .3;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1"><i class="bi bi-lock me-1"></i>Pendaftaran Ditutup</p>
                        <h3 class="fw-bold text-secondary mb-0">{{ $pendaftaranDitutup }}</h3>
                    </div>
                    <i class="bi bi-lock text-secondary" style="font-size: 2.5rem; opacity: .3;"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- DATA TERBARU --}}
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h3 class="h6 fw-semibold mb-0"><i class="bi bi-calendar-event me-1"></i>Kegiatan Terbaru</h3>
                </div>
                <div class="card-body p-0">
                    @if ($kegiatanTerbaru->isEmpty())
                        <p class="text-muted text-center p-4 mb-0">Belum ada kegiatan.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($kegiatanTerbaru as $k)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-semibold small">{{ $k->nama }}</div>
                                        <small class="text-muted">{{ $k->tanggal->translatedFormat('d M Y') }}</small>
                                    </div>
                                    <span class="badge bg-primary-subtle text-primary-emphasis">{{ $k->peserta ?? 0 }} peserta</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h3 class="h6 fw-semibold mb-0"><i class="bi bi-people me-1"></i>Anggota Terbaru</h3>
                </div>
                <div class="card-body p-0">
                    @if ($anggotaTerbaru->isEmpty())
                        <p class="text-muted text-center p-4 mb-0">Belum ada anggota.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($anggotaTerbaru as $a)
                                <li class="list-group-item d-flex align-items-center gap-2">
                                    <img src="{{ $a->foto_url }}" alt="{{ $a->nama }}"
                                         class="rounded-circle" style="width: 36px; height: 36px; object-fit: cover;">
                                    <div>
                                        <div class="fw-semibold small">{{ $a->nama }}</div>
                                        <small class="text-muted">{{ $a->jabatan }}</small>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection