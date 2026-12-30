@extends('admin.layouts.app')

@section('title', 'Laporan Daftar Pendaftar per Kegiatan')
@section('page-title', 'Laporan Pendaftar')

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
                <li class="breadcrumb-item active">Daftar Pendaftar per Kegiatan</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h4 fw-bold mb-1">Laporan Daftar Pendaftar per Kegiatan</h2>
                <p class="text-muted small mb-0">
                    Dokumen internal khusus administrator. Memuat identitas pendaftar individu maupun beregu serta status kehadiran.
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
                <form method="GET" action="{{ route('admin.laporan.pendaftar') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-md-3">
                        <label for="kegiatan_id" class="form-label small fw-semibold mb-1">Kegiatan</label>
                        <select name="kegiatan_id" id="kegiatan_id" class="form-select">
                            <option value="">Semua Kegiatan</option>
                            @foreach ($daftarKegiatan as $keg)
                                <option value="{{ $keg->id }}" {{ $kegiatanId === (int) $keg->id ? 'selected' : '' }}>
                                    {{ $keg->nama }} ({{ $keg->pendaftar_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="asal_instansi" class="form-label small fw-semibold mb-1">Asal Instansi</label>
                        <select name="asal_instansi" id="asal_instansi" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($daftarInstansi as $ins)
                                <option value="{{ $ins }}" {{ $asalInstansi === $ins ? 'selected' : '' }}>{{ $ins }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="status_kehadiran" class="form-label small fw-semibold mb-1">Kehadiran</label>
                        <select name="status_kehadiran" id="status_kehadiran" class="form-select">
                            <option value="">Semua Status</option>
                            @foreach (\App\Models\PendaftarKegiatan::STATUS_KEHADIRAN_LIST as $st)
                                <option value="{{ $st }}" {{ $statusKehadiran === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="tanggal_dari" class="form-label small fw-semibold mb-1">Daftar Dari</label>
                        <input type="date" name="tanggal_dari" id="tanggal_dari" value="{{ $tanggalDari }}" class="form-control">
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="tanggal_sampai" class="form-label small fw-semibold mb-1">Daftar Sampai</label>
                        <input type="date" name="tanggal_sampai" id="tanggal_sampai" value="{{ $tanggalSampai }}" class="form-control">
                    </div>
                    <div class="col-12 col-md-1 d-flex gap-1">
                        <button type="submit" class="btn btn-primary w-100" title="Terapkan Filter">
                            <i class="bi bi-funnel"></i>
                        </button>
                    </div>
                    <div class="col-12 col-md-4">
                        <input type="text" name="q" id="q" value="{{ $search }}"
                               class="form-control form-control-sm" placeholder="Cari nama, HP, email, tim...">
                    </div>
                    @if ($kegiatanId !== null || $statusKehadiran !== null || $asalInstansi !== null || $tanggalDari !== null || $tanggalSampai !== null || $search !== '')
                        <div class="col-auto">
                            <a href="{{ route('admin.laporan.pendaftar') }}" class="btn btn-sm btn-outline-secondary">Reset Filter</a>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

    {{-- KERTAS LAPORAN (A4 LANDSCAPE) --}}
    <div class="report-paper">
        @include('admin.laporan._kop', [
            'kop'          => $kop,
            'judulLaporan' => 'Laporan Daftar Pendaftar per Kegiatan',
            'subjudul'     => 'Dokumen internal khusus administrator — satu baris mewakili satu peserta',
            'filterAktif'  => $filterAktif,
        ])

        {{-- RINGKASAN STATISTIK --}}
        <div class="row g-2 mb-4">
            <div class="col-4 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Jumlah Pendaftar</div>
                    <div class="h5 fw-bold text-primary mb-0">{{ $totalPendaftar }}</div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Jumlah Hadir</div>
                    <div class="h5 fw-bold text-success mb-0">{{ $jumlahHadir }}</div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Tidak Hadir</div>
                    <div class="h5 fw-bold text-danger mb-0">{{ $tidakHadir }}</div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Belum Dicatat</div>
                    <div class="h5 fw-bold text-secondary mb-0">{{ $belumDicatat }}</div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Peserta Individu</div>
                    <div class="h5 fw-bold mb-0">{{ $jumlahIndividu }}</div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Peserta Beregu</div>
                    <div class="h5 fw-bold mb-0">{{ $jumlahBeregu }}</div>
                </div>
            </div>
        </div>

        {{-- TABEL DAFTAR PENDAFTAR --}}
        <div class="table-responsive">
            <table class="table table-bordered table-sm report-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 40px;" class="text-center">No</th>
                        <th style="width: 85px;">Kode</th>
                        <th>Nama Peserta</th>
                        <th>Kegiatan</th>
                        <th style="width: 130px;">Tim</th>
                        <th>Email / No. HP</th>
                        <th>Asal Instansi</th>
                        <th style="width: 115px;">Waktu Daftar</th>
                        <th style="width: 105px;" class="text-center">Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftar as $i => $p)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="text-nowrap">{{ $p->kode_registrasi }}</td>
                            <td class="fw-semibold">{{ $p->nama }}</td>
                            <td>{{ $p->kegiatan?->nama ?? '-' }}</td>
                            <td>{{ filled($p->nama_tim) ? $p->nama_tim : 'Individu' }}</td>
                            <td>
                                <div>{{ $p->email }}</div>
                                <div class="text-muted" style="font-size: 0.78rem;">{{ $p->no_hp }}</div>
                            </td>
                            <td>{{ $p->asal_instansi ?? '-' }}</td>
                            <td class="text-nowrap">{{ $p->created_at?->translatedFormat('d M Y, H:i') }}</td>
                            <td class="text-center">{{ $p->status_kehadiran }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-3">
                                Tidak ada data pendaftar untuk filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="small text-muted mt-2 mb-0">
            Catatan privasi: Data kontak pendaftar hanya digunakan untuk administrasi kegiatan Bidang Pemuda dan tidak dipublikasikan ke halaman umum.
            Jumlah pendaftar dihitung berdasarkan jumlah individu (satu baris = satu peserta), terpisah dari jumlah peserta hadir.
        </p>

        @include('admin.laporan._ttd')
    </div>

@endsection
