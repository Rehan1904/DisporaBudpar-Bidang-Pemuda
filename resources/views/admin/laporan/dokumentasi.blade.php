@extends('admin.layouts.app')

@section('title', 'Laporan Dokumentasi per Kegiatan')
@section('page-title', 'Laporan Dokumentasi')

@push('styles')
<style>
    @media print {
        @page {
            size: A4 portrait;
            margin: 12mm;
        }
    }
</style>
@endpush

@section('content')

    <div class="no-print">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.laporan.index') }}">Laporan</a></li>
                <li class="breadcrumb-item active">Dokumentasi per Kegiatan</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h4 fw-bold mb-1">Laporan Dokumentasi per Kegiatan</h2>
                <p class="text-muted small mb-0">
                    Rekapitulasi dokumentasi foto berdasarkan tahun dan keterkaitan ID kegiatan serta galeri umum.
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <button type="button" class="btn btn-primary" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Cetak Laporan
                </button>
            </div>
        </div>

        {{-- FILTER --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body py-3">
                <form method="GET" action="{{ route('admin.laporan.dokumentasi') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-sm-6 col-md-4">
                        <label for="tahun" class="form-label small fw-semibold mb-1">Tahun Dokumentasi</label>
                        <select name="tahun" id="tahun" class="form-select">
                            <option value="">Semua Tahun</option>
                            @foreach ($daftarTahun as $th)
                                <option value="{{ $th }}" {{ $tahun === (int) $th ? 'selected' : '' }}>{{ $th }}</option>
                            @endforeach
                            @if ($adaTanpaTahun)
                                <option value="tanpa_tahun" {{ $tahun === 'tanpa_tahun' ? 'selected' : '' }}>Tanpa Tahun</option>
                            @endif
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <label for="kegiatan_id" class="form-label small fw-semibold mb-1">Kegiatan Terkait</label>
                        <select name="kegiatan_id" id="kegiatan_id" class="form-select">
                            <option value="">Semua (Terkait &amp; Galeri Umum)</option>
                            <option value="umum" {{ $kegiatanId === 'umum' ? 'selected' : '' }}>Galeri Umum (Tanpa Kegiatan)</option>
                            @foreach ($daftarKegiatan as $keg)
                                <option value="{{ $keg->id }}" {{ $kegiatanId === (int) $keg->id ? 'selected' : '' }}>
                                    {{ $keg->nama }} ({{ $keg->dokumentasi_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-auto d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel me-1"></i> Terapkan Filter
                        </button>
                        @if ($tahun !== null || $kegiatanId !== null)
                            <a href="{{ route('admin.laporan.dokumentasi') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- KERTAS LAPORAN (A4 PORTRAIT) --}}
    <div class="report-paper">
        @include('admin.laporan._kop', [
            'kop'          => $kop,
            'judulLaporan' => 'Laporan Dokumentasi per Kegiatan',
            'subjudul'     => 'Rekap tahun memakai prioritas kolom tahun, lalu tahun dari tanggal, atau Tanpa Tahun',
            'filterAktif'  => $filterAktif,
        ])

        {{-- RINGKASAN --}}
        <div class="row g-2 mb-4">
            <div class="col-6 col-md-3">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Total Dokumentasi</div>
                    <div class="h5 fw-bold mb-0">{{ $totalDokumentasi }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Terkait Kegiatan</div>
                    <div class="h5 fw-bold text-success mb-0">{{ $terkaitKegiatan }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Galeri Umum</div>
                    <div class="h5 fw-bold text-secondary mb-0">{{ $galeriUmum }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Kegiatan Tanpa Dok.</div>
                    <div class="h5 fw-bold {{ $kegiatanTanpaDokumentasi->isNotEmpty() ? 'text-warning' : 'text-success' }} mb-0">
                        {{ $kegiatanTanpaDokumentasi->count() }}
                    </div>
                </div>
            </div>
        </div>

        {{-- A. REKAP PER TAHUN --}}
        <h3 class="h6 fw-bold mb-2">A. Rekapitulasi Berdasarkan Tahun</h3>
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-sm report-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tahun</th>
                        <th style="width: 130px;" class="text-center">Terkait Kegiatan</th>
                        <th style="width: 130px;" class="text-center">Galeri Umum</th>
                        <th style="width: 110px;" class="text-center">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekapTahun as $row)
                        <tr>
                            <td class="fw-semibold">{{ $row['tahun'] }}</td>
                            <td class="text-center">{{ $row['terkait'] }}</td>
                            <td class="text-center">{{ $row['umum'] }}</td>
                            <td class="text-center fw-semibold">{{ $row['total'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                Tidak ada data dokumentasi untuk filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- B. REKAP PER KEGIATAN (BERDASARKAN kegiatan_id) --}}
        <h3 class="h6 fw-bold mb-2">B. Rekapitulasi Berdasarkan Kegiatan Terkait</h3>
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-sm report-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 45px;" class="text-center">No</th>
                        <th>Kegiatan Terkait</th>
                        <th style="width: 130px;">Tanggal Kegiatan</th>
                        <th style="width: 110px;" class="text-center">Jumlah Foto</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekapKegiatan as $i => $row)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>
                                {{ $row['nama_kegiatan'] }}
                                @if ($row['kegiatan_id'] !== null)
                                    <span class="text-muted small">(ID #{{ $row['kegiatan_id'] }})</span>
                                @endif
                            </td>
                            <td>{{ $row['tanggal'] ?? '-' }}</td>
                            <td class="text-center fw-semibold">{{ $row['total'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                Tidak ada data dokumentasi untuk filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kegiatanTanpaDokumentasi->isNotEmpty())
            <div class="border rounded p-3 mb-4 small">
                <div class="fw-bold mb-1">Kegiatan yang Belum Memiliki Dokumentasi (Keseluruhan Data):</div>
                <ul class="mb-0">
                    @foreach ($kegiatanTanpaDokumentasi as $ktd)
                        <li>{{ $ktd->nama }} ({{ $ktd->tanggal->translatedFormat('d M Y') }})</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- C. DAFTAR DETAIL DOKUMENTASI --}}
        <h3 class="h6 fw-bold mb-2">C. Daftar Dokumentasi</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-sm report-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 45px;" class="text-center">No</th>
                        <th>Nama / Keterangan</th>
                        <th>Kegiatan Terkait</th>
                        <th style="width: 115px;">Tanggal</th>
                        <th style="width: 95px;" class="text-center">Tahun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dokumentasi as $i => $dok)
                        @php
                            $tahunTampil = $dok->tahun ?? $dok->tanggal?->year ?? 'Tanpa Tahun';
                        @endphp
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $dok->nama ?? '-' }}</td>
                            <td>
                                @if ($dok->kegiatan)
                                    {{ $dok->kegiatan->nama }}
                                    <span class="text-muted small">(ID #{{ $dok->kegiatan_id }})</span>
                                @else
                                    Galeri Umum
                                @endif
                            </td>
                            <td>{{ $dok->tanggal ? $dok->tanggal->translatedFormat('d M Y') : '-' }}</td>
                            <td class="text-center">{{ $tahunTampil }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                Tidak ada data dokumentasi untuk filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('admin.laporan._ttd')
    </div>

@endsection
