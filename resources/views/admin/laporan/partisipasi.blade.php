@extends('admin.layouts.app')

@section('title', 'Laporan Partisipasi')
@section('page-title', 'Laporan Partisipasi')

@push('styles')
<style>
    @media print {
        @page {
            size: A4 landscape;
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
                <li class="breadcrumb-item active">Partisipasi</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h4 fw-bold mb-1">Laporan Partisipasi Pendaftaran &amp; Kehadiran</h2>
                <p class="text-muted small mb-0">
                    Analisis proporsi pendaftar antar kegiatan, perbandingan pendaftar vs hadir, individu/beregu, asal instansi, dan tren pendaftaran.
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

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body py-3">
                <form method="GET" action="{{ route('admin.laporan.partisipasi') }}" class="row g-2 align-items-end">
                    <div class="col-6 col-md-3">
                        <label for="tahun" class="form-label small fw-semibold mb-1">Tahun Kegiatan</label>
                        <select name="tahun" id="tahun" class="form-select">
                            <option value="">Semua Tahun</option>
                            @foreach ($daftarTahun as $th)
                                <option value="{{ $th }}" {{ $tahun === (int) $th ? 'selected' : '' }}>{{ $th }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-auto d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel me-1"></i> Terapkan Filter
                        </button>
                        @if ($tahun !== null)
                            <a href="{{ route('admin.laporan.partisipasi') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="report-paper">
        @include('admin.laporan._kop', [
            'kop'          => $kop,
            'judulLaporan' => 'Laporan Partisipasi Pendaftaran dan Kehadiran',
            'subjudul'     => 'Proporsi pendaftar antar kegiatan — jumlah pendaftar berbeda dengan jumlah hadir',
            'filterAktif'  => $filterAktif,
        ])

        {{-- RINGKASAN --}}
        <div class="row g-2 mb-4">
            <div class="col-6 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Jumlah Pendaftar</div>
                    <div class="h5 fw-bold text-primary mb-0">{{ $totalPendaftar }}</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Jumlah Hadir</div>
                    <div class="h5 fw-bold text-success mb-0">{{ $totalHadir }}</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Tidak Hadir</div>
                    <div class="h5 fw-bold text-danger mb-0">{{ $totalTidakHadir }}</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Belum Dicatat</div>
                    <div class="h5 fw-bold text-secondary mb-0">{{ $totalBelumDicatat }}</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Peserta Individu</div>
                    <div class="h5 fw-bold mb-0">{{ $jumlahIndividu }}</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Peserta Beregu</div>
                    <div class="h5 fw-bold mb-0">{{ $jumlahBeregu }}</div>
                </div>
            </div>
        </div>

        {{-- A. PROPORSI PENDAFTAR & PERBANDINGAN HADIR PER KEGIATAN --}}
        <h3 class="h6 fw-bold mb-2">A. Proporsi Pendaftar Antar Kegiatan dan Perbandingan Kehadiran</h3>
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-sm report-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 40px;" class="text-center">No</th>
                        <th>Kegiatan</th>
                        <th style="width: 105px;">Tanggal</th>
                        <th style="width: 90px;" class="text-center">Pendaftar</th>
                        <th style="width: 100px;" class="text-center">Proporsi</th>
                        <th style="width: 80px;" class="text-center">Hadir</th>
                        <th style="width: 85px;" class="text-center">Tidak Hadir</th>
                        <th style="width: 95px;" class="text-center">Belum Dicatat</th>
                        <th style="width: 95px;" class="text-center">Rasio Hadir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perKegiatan as $i => $k)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $k->nama }}</td>
                            <td>{{ $k->tanggal->translatedFormat('d M Y') }}</td>
                            <td class="text-center fw-semibold">{{ $k->pendaftar_count }}</td>
                            <td class="text-center">{{ number_format($k->proporsi_pendaftar, 1) }}%</td>
                            <td class="text-center">{{ $k->jumlah_hadir }}</td>
                            <td class="text-center">{{ $k->jumlah_tidak_hadir }}</td>
                            <td class="text-center">{{ $k->jumlah_belum_dicatat }}</td>
                            <td class="text-center">{{ number_format($k->rasio_hadir, 1) }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-3">Belum ada data kegiatan untuk filter yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="row g-4">
            {{-- B. REKAP ASAL INSTANSI --}}
            <div class="col-md-6">
                <h3 class="h6 fw-bold mb-2">B. Peserta Berdasarkan Asal Sekolah / Instansi</h3>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm report-table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 40px;" class="text-center">No</th>
                                <th>Asal Instansi / Komunitas</th>
                                <th style="width: 90px;" class="text-center">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rekapInstansi as $i => $row)
                                <tr>
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td>{{ $row['instansi'] }}</td>
                                    <td class="text-center fw-semibold">{{ $row['total'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Belum ada data pendaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- C. TREN PENDAFTARAN PER BULAN --}}
            <div class="col-md-6">
                <h3 class="h6 fw-bold mb-2">C. Tren Pendaftaran Berdasarkan Tanggal / Bulan</h3>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm report-table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Periode (Bulan)</th>
                                <th style="width: 110px;" class="text-center">Jumlah Pendaftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($trenBulanan as $row)
                                <tr>
                                    <td>{{ $row['label'] }}</td>
                                    <td class="text-center fw-semibold">{{ $row['total'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-3">Data tren belum tersedia (belum ada pendaftar).</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($trenBulanan->count() === 1)
                    <div class="small text-muted mt-1">
                        Data pendaftaran baru tercatat pada 1 periode bulan sehingga grafik tren lintas bulan belum dapat disimpulkan.
                    </div>
                @endif
            </div>
        </div>

        <p class="small text-muted mt-3 mb-0">
            Catatan: <em>Proporsi Pendaftar Antar Kegiatan</em> bukan tingkat minat seluruh masyarakat. Jumlah pendaftar belum tentu sama dengan jumlah peserta yang hadir, dan tidak mencerminkan jumlah pengunjung yang melihat informasi kegiatan.
        </p>

        @include('admin.laporan._ttd')
    </div>

@endsection
