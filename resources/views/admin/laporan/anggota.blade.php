@extends('admin.layouts.app')

@section('title', 'Laporan Data Anggota')
@section('page-title', 'Laporan Data Anggota')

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
                <li class="breadcrumb-item active">Data Anggota</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h4 fw-bold mb-1">Laporan Data Anggota</h2>
                <p class="text-muted small mb-0">
                    Rekapitulasi total, status, jabatan, dan daftar anggota kondisi terkini.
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
                <form method="GET" action="{{ route('admin.laporan.anggota') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-sm-6 col-md-4">
                        <label for="status" class="form-label small fw-semibold mb-1">Status Anggota</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="Aktif" {{ $status === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Tidak Aktif" {{ $status === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <label for="jabatan" class="form-label small fw-semibold mb-1">Jabatan</label>
                        <select name="jabatan" id="jabatan" class="form-select">
                            <option value="">Semua Jabatan</option>
                            @foreach ($daftarJabatan as $jab)
                                <option value="{{ $jab }}" {{ $jabatan === $jab ? 'selected' : '' }}>
                                    {{ $jab }}
                                </option>
                            @endforeach
                            @if ($adaJabatanKosong)
                                <option value="__kosong__" {{ $jabatan === '__kosong__' ? 'selected' : '' }}>
                                    Belum Diisi
                                </option>
                            @endif
                        </select>
                    </div>
                    <div class="col-12 col-md-auto d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel me-1"></i> Terapkan Filter
                        </button>
                        @if ($status !== null || $jabatan !== null)
                            <a href="{{ route('admin.laporan.anggota') }}" class="btn btn-outline-secondary">Reset</a>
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
            'judulLaporan' => 'Laporan Data Anggota Bidang Pemuda',
            'subjudul'     => 'Data kondisi terkini per tanggal cetak (bukan histori tahunan)',
            'filterAktif'  => $filterAktif,
        ])

        {{-- RINGKASAN STATISTIK (SESUAI HASIL FILTER) --}}
        <div class="row g-3 mb-4">
            <div class="col-4">
                <div class="border rounded p-3 text-center h-100">
                    <div class="small text-muted mb-1">Total Anggota</div>
                    <div class="h4 fw-bold mb-0">{{ $total }}</div>
                </div>
            </div>
            <div class="col-4">
                <div class="border rounded p-3 text-center h-100">
                    <div class="small text-muted mb-1">Aktif</div>
                    <div class="h4 fw-bold text-success mb-0">{{ $aktif }}</div>
                </div>
            </div>
            <div class="col-4">
                <div class="border rounded p-3 text-center h-100">
                    <div class="small text-muted mb-1">Tidak Aktif</div>
                    <div class="h4 fw-bold text-secondary mb-0">{{ $tidakAktif }}</div>
                </div>
            </div>
        </div>

        {{-- REKAP BERDASARKAN JABATAN --}}
        <h3 class="h6 fw-bold mb-2">A. Rekapitulasi Berdasarkan Jabatan</h3>
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-sm report-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;" class="text-center">No</th>
                        <th>Jabatan</th>
                        <th style="width: 110px;" class="text-center">Aktif</th>
                        <th style="width: 110px;" class="text-center">Tidak Aktif</th>
                        <th style="width: 110px;" class="text-center">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekapJabatan as $i => $row)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $row['jabatan'] }}</td>
                            <td class="text-center">{{ $row['aktif'] }}</td>
                            <td class="text-center">{{ $row['tidak_aktif'] }}</td>
                            <td class="text-center fw-semibold">{{ $row['total'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                Tidak ada data anggota untuk filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($rekapJabatan->isNotEmpty())
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="2" class="text-end">Total</td>
                            <td class="text-center">{{ $aktif }}</td>
                            <td class="text-center">{{ $tidakAktif }}</td>
                            <td class="text-center">{{ $total }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        {{-- DAFTAR ANGGOTA --}}
        <h3 class="h6 fw-bold mb-2">B. Daftar Anggota</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-sm report-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;" class="text-center">No</th>
                        <th>Nama</th>
                        <th style="width: 220px;">Jabatan</th>
                        <th style="width: 120px;" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($anggota as $i => $a)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $a->nama }}</td>
                            <td>{{ filled($a->jabatan) ? $a->jabatan : 'Belum Diisi' }}</td>
                            <td class="text-center">{{ $a->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                Tidak ada data anggota untuk filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('admin.laporan._ttd')
    </div>

@endsection
