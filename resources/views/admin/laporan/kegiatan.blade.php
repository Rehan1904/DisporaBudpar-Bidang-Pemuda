@extends('admin.layouts.app')

@section('title', 'Laporan Kegiatan & Perbandingan Pendaftar')
@section('page-title', 'Laporan Kegiatan')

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
                <li class="breadcrumb-item active">Kegiatan &amp; Perbandingan Pendaftar</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h4 fw-bold mb-1">Laporan Kegiatan &amp; Perbandingan Pendaftar</h2>
                <p class="text-muted small mb-0">
                    Rekap kegiatan, jumlah pendaftar, jumlah hadir, proporsi pendaftar antar kegiatan, dan peserta data lama.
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

        {{-- FILTER (SELURUH KONDISI DITERAPKAN SEBAGAI AND) --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body py-3">
                <form method="GET" action="{{ route('admin.laporan.kegiatan') }}" class="row g-2 align-items-end">
                    <div class="col-6 col-md-2">
                        <label for="tahun" class="form-label small fw-semibold mb-1">Tahun</label>
                        <select name="tahun" id="tahun" class="form-select">
                            <option value="">Semua Tahun</option>
                            @foreach ($daftarTahun as $th)
                                <option value="{{ $th }}" {{ $tahun === (int) $th ? 'selected' : '' }}>{{ $th }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="tanggal_dari" class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                        <input type="date" name="tanggal_dari" id="tanggal_dari" value="{{ $tanggalDari }}" class="form-control">
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="tanggal_sampai" class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                        <input type="date" name="tanggal_sampai" id="tanggal_sampai" value="{{ $tanggalSampai }}" class="form-control">
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="status_pendaftaran" class="form-label small fw-semibold mb-1">Status Daftar</label>
                        <select name="status_pendaftaran" id="status_pendaftaran" class="form-select">
                            <option value="">Semua</option>
                            <option value="dibuka" {{ $statusPendaftaran === 'dibuka' ? 'selected' : '' }}>Dibuka</option>
                            <option value="ditutup" {{ $statusPendaftaran === 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                            <option value="tidak_aktif" {{ $statusPendaftaran === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2">
                        <label for="penyelenggara" class="form-label small fw-semibold mb-1">Penyelenggara</label>
                        <select name="penyelenggara" id="penyelenggara" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($daftarPenyelenggara as $pl)
                                <option value="{{ $pl }}" {{ $penyelenggara === $pl ? 'selected' : '' }}>{{ $pl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                        @if ($tahun !== null || $tanggalDari !== null || $tanggalSampai !== null || $statusPendaftaran !== null || $penyelenggara !== null)
                            <a href="{{ route('admin.laporan.kegiatan') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>
                <div class="small text-muted mt-2">
                    Jika <em>Tahun</em> dan rentang tanggal diisi bersamaan, keduanya diterapkan sebagai kondisi <strong>DAN (AND)</strong>.
                </div>
            </div>
        </div>
    </div>

    {{-- KERTAS LAPORAN (A4 LANDSCAPE) --}}
    <div class="report-paper">
        @include('admin.laporan._kop', [
            'kop'          => $kop,
            'judulLaporan' => 'Laporan Kegiatan dan Perbandingan Pendaftar',
            'subjudul'     => 'Pemisahan data pendaftar internal, jumlah hadir, serta data peserta lama (input manual)',
            'filterAktif'  => $filterAktif,
        ])

        {{-- RINGKASAN STATISTIK --}}
        <div class="row g-2 mb-4">
            <div class="col-4 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Total Kegiatan</div>
                    <div class="h5 fw-bold mb-0">{{ $totalKegiatan }}</div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Pendaftar</div>
                    <div class="h5 fw-bold text-primary mb-0">{{ $totalPendaftar }}</div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Hadir</div>
                    <div class="h5 fw-bold text-success mb-0">{{ $totalHadir }}</div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Tidak Hadir</div>
                    <div class="h5 fw-bold text-danger mb-0">{{ $totalTidakHadir }}</div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Belum Dicatat</div>
                    <div class="h5 fw-bold text-secondary mb-0">{{ $totalBelumDicatat }}</div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Total Tim</div>
                    <div class="h5 fw-bold mb-0">{{ $totalTim }}</div>
                </div>
            </div>
        </div>

        {{-- A. REKAP BERDASARKAN TAHUN --}}
        <h3 class="h6 fw-bold mb-2">A. Rekapitulasi Berdasarkan Tahun</h3>
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-sm report-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 90px;" class="text-center">Tahun</th>
                        <th class="text-center">Jumlah Kegiatan</th>
                        <th class="text-center">Jumlah Pendaftar</th>
                        <th class="text-center">Jumlah Hadir</th>
                        <th class="text-center">Dokumentasi</th>
                        <th class="text-center">Peserta Lama (Input Manual)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekapTahun as $row)
                        <tr>
                            <td class="text-center fw-semibold">{{ $row['tahun'] }}</td>
                            <td class="text-center">{{ $row['jumlah_kegiatan'] }}</td>
                            <td class="text-center">{{ $row['jumlah_pendaftar'] }}</td>
                            <td class="text-center">{{ $row['jumlah_hadir'] }}</td>
                            <td class="text-center">{{ $row['dokumentasi'] }}</td>
                            <td class="text-center">{{ $row['peserta_lama'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">
                                Tidak ada data kegiatan untuk filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- B. DAFTAR KEGIATAN & PROPORSI PENDAFTAR ANTAR KEGIATAN --}}
        <h3 class="h6 fw-bold mb-2">B. Daftar Kegiatan dan Proporsi Pendaftar Antar Kegiatan</h3>
        <div class="table-responsive mb-2">
            <table class="table table-bordered table-sm report-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 40px;" class="text-center">No</th>
                        <th>Nama Kegiatan</th>
                        <th style="width: 110px;">Tanggal</th>
                        <th>Lokasi / Penyelenggara</th>
                        <th style="width: 95px;" class="text-center">Status Daftar</th>
                        <th style="width: 75px;" class="text-center">Pendaftar</th>
                        <th style="width: 60px;" class="text-center">Hadir</th>
                        <th style="width: 70px;" class="text-center">Tidak Hadir</th>
                        <th style="width: 75px;" class="text-center">Belum Dicatat</th>
                        <th style="width: 55px;" class="text-center">Tim</th>
                        <th style="width: 80px;" class="text-center">Proporsi</th>
                        <th style="width: 55px;" class="text-center">Dok.</th>
                        <th style="width: 80px;" class="text-center">Peserta Lama</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perbandingan as $i => $k)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>
                                <span class="fw-semibold">{{ $k->nama }}</span>
                            </td>
                            <td>{{ $k->tanggal->translatedFormat('d M Y') }}</td>
                            <td>
                                <div>{{ $k->lokasi ?? '-' }}</div>
                                <div class="text-muted" style="font-size: 0.78rem;">{{ $k->penyelenggara ?? '-' }}</div>
                            </td>
                            <td class="text-center">
                                @if ($k->is_pendaftaran_dibuka)
                                    Dibuka
                                @elseif ($k->buka_pendaftaran)
                                    Ditutup
                                @else
                                    Tidak Aktif
                                @endif
                            </td>
                            <td class="text-center fw-semibold">{{ $k->pendaftar_count }}</td>
                            <td class="text-center">{{ $k->jumlah_hadir }}</td>
                            <td class="text-center">{{ $k->jumlah_tidak_hadir }}</td>
                            <td class="text-center">{{ $k->jumlah_belum_dicatat }}</td>
                            <td class="text-center">{{ $k->jumlah_tim }}</td>
                            <td class="text-center">{{ number_format($k->proporsi_pendaftar, 1) }}%</td>
                            <td class="text-center">{{ $k->dokumentasi_count }}</td>
                            <td class="text-center">{{ $k->peserta ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="text-center text-muted py-3">
                                Tidak ada data kegiatan untuk filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($perbandingan->isNotEmpty())
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="5" class="text-end">Total</td>
                            <td class="text-center">{{ $totalPendaftar }}</td>
                            <td class="text-center">{{ $totalHadir }}</td>
                            <td class="text-center">{{ $totalTidakHadir }}</td>
                            <td class="text-center">{{ $totalBelumDicatat }}</td>
                            <td class="text-center">{{ $totalTim }}</td>
                            <td class="text-center">{{ $totalPendaftar > 0 ? '100.0%' : '0.0%' }}</td>
                            <td class="text-center">{{ $totalDokumentasi }}</td>
                            <td class="text-center">{{ $totalPesertaLama }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
        <p class="small text-muted mb-0">
            Catatan: <em>Proporsi Pendaftar Antar Kegiatan</em> dihitung dari pembagian jumlah pendaftar masing-masing kegiatan terhadap total pendaftar seluruh kegiatan pada hasil filter ini. Kolom <em>Peserta Lama (Manual)</em> berasal dari catatan historis <code>kegiatan.peserta</code> dan tidak digabungkan dengan jumlah pendaftar online maupun jumlah hadir.
        </p>

        @include('admin.laporan._ttd')
    </div>

@endsection
