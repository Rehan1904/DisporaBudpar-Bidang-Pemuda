@extends('admin.layouts.app')

@section('title', 'Laporan Daftar Hadir Kegiatan')
@section('page-title', 'Daftar Hadir')

@push('styles')
<style>
    .ttd-cell {
        height: 44px;
        min-width: 130px;
    }
    @media print {
        @page {
            size: A4 portrait;
            margin: 12mm;
        }
        .ttd-cell {
            height: 46px;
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
                <li class="breadcrumb-item active">Daftar Hadir</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h4 fw-bold mb-1">Laporan Daftar Hadir (Siap Cetak)</h2>
                <p class="text-muted small mb-0">
                    Dokumen daftar hadir manual per kegiatan dengan kolom tanda tangan fisik dan rekap status kehadiran dari admin.
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <button type="button" class="btn btn-primary" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Cetak Daftar Hadir
                </button>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body py-3">
                <form method="GET" action="{{ route('admin.laporan.kehadiran') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-md-6">
                        <label for="kegiatan_id" class="form-label small fw-semibold mb-1">Pilih Kegiatan</label>
                        <select name="kegiatan_id" id="kegiatan_id" class="form-select">
                            <option value="">— Pilih Kegiatan —</option>
                            @foreach ($daftarKegiatan as $keg)
                                <option value="{{ $keg->id }}" {{ $kegiatanTerpilih && $kegiatanTerpilih->id === $keg->id ? 'selected' : '' }}>
                                    {{ $keg->nama }} ({{ $keg->tanggal->translatedFormat('d M Y') }} — {{ $keg->pendaftar_count }} pendaftar)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel me-1"></i> Tampilkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="report-paper">
        @include('admin.laporan._kop', [
            'kop'          => $kop,
            'judulLaporan' => 'Daftar Hadir Peserta Kegiatan',
            'subjudul'     => $kegiatanTerpilih
                ? $kegiatanTerpilih->nama . ' — ' . $kegiatanTerpilih->tanggal->translatedFormat('d F Y')
                : 'Pilih kegiatan untuk menampilkan daftar hadir peserta',
            'filterAktif'  => $filterAktif,
        ])

        @if ($kegiatanTerpilih)
            <div class="row g-2 mb-3 small">
                <div class="col-md-6">
                    <strong>Nama Kegiatan:</strong> {{ $kegiatanTerpilih->nama }}<br>
                    <strong>Tanggal:</strong> {{ $kegiatanTerpilih->tanggal->translatedFormat('d F Y') }}
                </div>
                <div class="col-md-6">
                    <strong>Lokasi:</strong> {{ $kegiatanTerpilih->lokasi ?? '-' }}<br>
                    <strong>Penyelenggara:</strong> {{ $kegiatanTerpilih->penyelenggara ?? '-' }}
                </div>
            </div>

            <div class="row g-2 mb-4">
                <div class="col-6 col-md-3">
                    <div class="border rounded p-2 text-center">
                        <div class="small text-muted">Total Pendaftar</div>
                        <div class="h5 fw-bold mb-0">{{ $ringkasan['total'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="border rounded p-2 text-center">
                        <div class="small text-muted">Hadir (Admin)</div>
                        <div class="h5 fw-bold text-success mb-0">{{ $ringkasan['hadir'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="border rounded p-2 text-center">
                        <div class="small text-muted">Tidak Hadir</div>
                        <div class="h5 fw-bold text-danger mb-0">{{ $ringkasan['tidak_hadir'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="border rounded p-2 text-center">
                        <div class="small text-muted">Belum Dicatat</div>
                        <div class="h5 fw-bold text-secondary mb-0">{{ $ringkasan['belum_dicatat'] }}</div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-sm report-table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 40px;" class="text-center">No</th>
                            <th>Nama Peserta</th>
                            <th style="width: 120px;">Tim</th>
                            <th style="width: 150px;">Asal Instansi</th>
                            <th style="width: 105px;" class="text-center">Status (Admin)</th>
                            <th style="width: 145px;" class="text-center">Tanda Tangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peserta as $i => $p)
                            <tr>
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $p->nama }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $p->kode_registrasi }}</div>
                                </td>
                                <td>{{ filled($p->nama_tim) ? $p->nama_tim : 'Individu' }}</td>
                                <td>{{ $p->asal_instansi ?? '-' }}</td>
                                <td class="text-center small">{{ $p->status_kehadiran }}</td>
                                <td class="ttd-cell small text-muted" style="vertical-align: top;">
                                    {{ $i + 1 }}.
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada peserta terdaftar pada kegiatan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="small text-muted mt-2 mb-0">
                Catatan: Kolom tanda tangan disediakan untuk tanda tangan fisik/manual saat pelaksanaan kegiatan (bukan tanda tangan digital).
            </p>
        @else
            <p class="text-muted text-center py-4 mb-0">
                Silakan pilih kegiatan pada filter di atas untuk menampilkan dan mencetak daftar hadir.
            </p>
        @endif

        @include('admin.laporan._ttd')
    </div>

@endsection
