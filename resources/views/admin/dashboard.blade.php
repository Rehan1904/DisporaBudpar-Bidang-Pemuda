@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    <div class="mb-4">
        <h2 class="h4 fw-bold mb-1">Selamat datang, {{ auth()->user()->name }}</h2>
        <p class="text-muted mb-0">Ringkasan data aktual Portal Pemuda Banjarbaru dari database.</p>
    </div>

    {{-- STATISTIK UTAMA --}}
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

    {{-- STATISTIK KEHADIRAN & KEGIATAN TERBANYAK --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <a href="{{ route('admin.pendaftaran.index', ['status_kehadiran' => 'Hadir']) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body py-3">
                        <div class="small text-muted"><i class="bi bi-check2-circle me-1"></i>Peserta Hadir</div>
                        <div class="h3 fw-bold text-success mb-0">{{ $totalHadir }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('admin.pendaftaran.index', ['status_kehadiran' => 'Tidak Hadir']) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body py-3">
                        <div class="small text-muted"><i class="bi bi-x-circle me-1"></i>Tidak Hadir</div>
                        <div class="h3 fw-bold text-danger mb-0">{{ $totalTidakHadir }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('admin.pendaftaran.index', ['status_kehadiran' => 'Belum Dicatat']) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body py-3">
                        <div class="small text-muted"><i class="bi bi-hourglass me-1"></i>Belum Dicatat</div>
                        <div class="h3 fw-bold text-secondary mb-0">{{ $totalBelumDicatat }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="small text-muted"><i class="bi bi-trophy me-1"></i>Pendaftar Terbanyak</div>
                    @if ($kegiatanTerbanyak)
                        <div class="fw-bold small text-dark text-truncate" title="{{ $kegiatanTerbanyak->nama }}">
                            {{ $kegiatanTerbanyak->nama }}
                        </div>
                        <div class="small text-primary fw-semibold">{{ $kegiatanTerbanyak->pendaftar_count }} pendaftar</div>
                    @else
                        <div class="small text-muted mt-1">Belum ada pendaftar</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- PERBANDINGAN JUMLAH PENDAFTAR ANTAR KEGIATAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <h3 class="h6 fw-semibold mb-0">
                <i class="bi bi-bar-chart-line me-1"></i> Proporsi Pendaftar Antar Kegiatan
            </h3>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.laporan.partisipasi') }}" class="btn btn-sm btn-outline-primary">
                    Laporan Partisipasi
                </a>
                <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-sm btn-outline-secondary">
                    Kelola Kegiatan
                </a>
            </div>
        </div>
        <div class="card-body">
            @if ($perbandinganPendaftar->isEmpty())
                <p class="text-muted text-center mb-0 py-3">Belum ada data kegiatan.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kegiatan</th>
                                <th class="text-center" style="width: 105px;">Pendaftar</th>
                                <th class="text-center" style="width: 85px;">Hadir</th>
                                <th style="width: 190px;">Proporsi</th>
                                <th class="text-end" style="width: 190px;">Akses Cepat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($perbandinganPendaftar as $k)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $k->nama }}</div>
                                        <div class="small text-muted">{{ $k->tanggal->translatedFormat('d M Y') }}</div>
                                    </td>
                                    <td class="text-center fw-semibold">{{ $k->pendaftar_count }}</td>
                                    <td class="text-center text-success">{{ $k->jumlah_hadir }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 10px;">
                                                <div class="progress-bar bg-primary" role="progressbar"
                                                     style="width: {{ $k->proporsi_pendaftar }}%;"
                                                     aria-valuenow="{{ $k->proporsi_pendaftar }}"
                                                     aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="small text-muted" style="min-width: 44px;">
                                                {{ number_format($k->proporsi_pendaftar, 1) }}%
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('admin.pendaftaran.index', ['kegiatan_id' => $k->id]) }}"
                                           class="btn btn-sm btn-outline-primary py-0 px-2" title="Daftar Pendaftar">
                                            <i class="bi bi-people"></i>
                                        </a>
                                        <a href="{{ route('admin.dokumentasi.index', ['kegiatan_id' => $k->id]) }}"
                                           class="btn btn-sm btn-outline-success py-0 px-2" title="Dokumentasi ({{ $k->dokumentasi_count }})">
                                            <i class="bi bi-images"></i>
                                        </a>
                                        <a href="{{ route('admin.laporan.kehadiran', ['kegiatan_id' => $k->id]) }}"
                                           class="btn btn-sm btn-outline-secondary py-0 px-2" title="Daftar Hadir Cetak">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($totalPendaftar === 0)
                    <p class="small text-muted mb-0 mt-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Belum ada pendaftar masuk melalui formulir internal. Proporsi akan terisi otomatis saat peserta mendaftar.
                    </p>
                @endif
            @endif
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
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.pendaftaran.index', ['kegiatan_id' => $k->id]) }}"
                                           class="badge bg-primary-subtle text-primary-emphasis text-decoration-none">
                                            {{ $k->pendaftar_count }} pendaftar
                                        </a>
                                        <a href="{{ route('admin.dokumentasi.index', ['kegiatan_id' => $k->id]) }}"
                                           class="badge bg-success-subtle text-success-emphasis text-decoration-none">
                                            {{ $k->dokumentasi_count }} foto
                                        </a>
                                    </div>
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
