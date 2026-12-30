@extends('admin.layouts.app')

@section('title', 'Laporan Rekapitulasi Tahunan')
@section('page-title', 'Rekapitulasi Tahunan')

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
                <li class="breadcrumb-item active">Rekapitulasi Tahunan</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h4 fw-bold mb-1">Laporan Rekapitulasi Tahunan</h2>
                <p class="text-muted small mb-0">
                    Ringkasan lintas modul yang memisahkan data kondisi terkini dan data historis tahun terpilih.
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

        {{-- FILTER TAHUN --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body py-3">
                <form method="GET" action="{{ route('admin.laporan.tahunan') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-sm-6 col-md-4">
                        <label for="tahun" class="form-label small fw-semibold mb-1">Pilih Tahun Rekapitulasi</label>
                        <select name="tahun" id="tahun" class="form-select">
                            @foreach ($daftarTahun as $th)
                                <option value="{{ $th }}" {{ $tahun === (int) $th ? 'selected' : '' }}>{{ $th }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel me-1"></i> Tampilkan Tahun
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- KERTAS LAPORAN (A4 PORTRAIT) --}}
    <div class="report-paper">
        @include('admin.laporan._kop', [
            'kop'          => $kop,
            'judulLaporan' => 'Laporan Rekapitulasi Tahunan Portal Bidang Pemuda',
            'subjudul'     => 'Pemisahan antara data kondisi terkini (snapshot) dan data historis tahun terpilih',
            'filterAktif'  => $filterAktif,
        ])

        {{-- BAGIAN A: KONDISI TERKINI --}}
        <h3 class="h6 fw-bold mb-2">A. Data Kondisi Terkini (Snapshot per Tanggal Cetak)</h3>
        <p class="small text-muted mb-2">
            Bagian ini menunjukkan posisi data saat laporan dicetak (bukan posisi historis akhir tahun {{ $tahun }}).
        </p>
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-sm report-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Indikator</th>
                        <th style="width: 140px;" class="text-center">Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Total Anggota</td>
                        <td class="text-center fw-semibold">{{ $anggotaTotal }}</td>
                        <td class="text-muted small">Seluruh anggota tercatat saat ini</td>
                    </tr>
                    <tr>
                        <td>Anggota Aktif</td>
                        <td class="text-center">{{ $anggotaAktif }}</td>
                        <td class="text-muted small">Status: Aktif</td>
                    </tr>
                    <tr>
                        <td>Anggota Tidak Aktif</td>
                        <td class="text-center">{{ $anggotaTidakAktif }}</td>
                        <td class="text-muted small">Status: Tidak Aktif</td>
                    </tr>
                    <tr>
                        <td>Kegiatan Membuka Pendaftaran Saat Ini</td>
                        <td class="text-center">{{ $pendaftaranDibukaNow }}</td>
                        <td class="text-muted small">Aktif dan batas pendaftaran ≥ tanggal cetak (WITA)</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- BAGIAN B: DATA HISTORIS TAHUN TERPILIH --}}
        <h3 class="h6 fw-bold mb-2">B. Ringkasan Data Historis Tahun {{ $tahun }}</h3>
        <div class="row g-2 mb-3">
            <div class="col-6 col-md-4">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Jumlah Kegiatan</div>
                    <div class="h5 fw-bold mb-0">{{ $totalKegiatanTahun }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Jumlah Pendaftar</div>
                    <div class="h5 fw-bold text-primary mb-0">{{ $totalPendaftarTahun }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Jumlah Hadir</div>
                    <div class="h5 fw-bold text-success mb-0">{{ $totalHadirTahun }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Dokumentasi (Terkait)</div>
                    <div class="h5 fw-bold mb-0">{{ $dokTahunTerkait }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Dokumentasi (Galeri Umum)</div>
                    <div class="h5 fw-bold text-secondary mb-0">{{ $dokTahunUmum }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="border rounded p-2 text-center h-100">
                    <div class="small text-muted">Peserta Lama (Manual)</div>
                    <div class="h5 fw-bold text-secondary mb-0">{{ $totalPesertaLamaTahun }}</div>
                </div>
            </div>
        </div>

        <p class="small text-muted mb-3">
            Total dokumentasi tahun {{ $tahun }}: <strong>{{ $dokTahunTotal }}</strong> foto
            ({{ $dokTahunTerkait }} terkait kegiatan, {{ $dokTahunUmum }} galeri umum).<br>
            Komposisi pendaftar tahun {{ $tahun }}: <strong>{{ $jumlahIndividuTahun }}</strong> individu, <strong>{{ $jumlahBereguTahun }}</strong> beregu |
            Tidak Hadir: <strong>{{ $totalTidakHadirTahun }}</strong>.
        </p>

        @if ($instansiTahun->isNotEmpty())
            <h3 class="h6 fw-bold mb-2">C. Peserta Tahun {{ $tahun }} Berdasarkan Asal Instansi</h3>
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-sm report-table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 45px;" class="text-center">No</th>
                            <th>Asal Sekolah / Instansi / Komunitas</th>
                            <th style="width: 110px;" class="text-center">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($instansiTahun as $i => $row)
                            <tr>
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td>{{ $row['instansi'] }}</td>
                                <td class="text-center fw-semibold">{{ $row['total'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- TABEL RINCIAN KEGIATAN TAHUN TERPILIH --}}
        <h3 class="h6 fw-bold mb-2">{{ $instansiTahun->isNotEmpty() ? 'D' : 'C' }}. Rincian Kegiatan &amp; Proporsi Pendaftar Antar Kegiatan ({{ $tahun }})</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-sm report-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 40px;" class="text-center">No</th>
                        <th>Nama Kegiatan</th>
                        <th style="width: 100px;">Tanggal</th>
                        <th style="width: 75px;" class="text-center">Jumlah Pendaftar</th>
                        <th style="width: 70px;" class="text-center">Jumlah Hadir</th>
                        <th style="width: 85px;" class="text-center">Proporsi</th>
                        <th style="width: 60px;" class="text-center">Dok.</th>
                        <th style="width: 80px;" class="text-center">Peserta Lama</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kegiatanTahun as $i => $k)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $k->nama }}</td>
                            <td>{{ $k->tanggal->translatedFormat('d M Y') }}</td>
                            <td class="text-center fw-semibold">{{ $k->pendaftar_count }}</td>
                            <td class="text-center">{{ $k->jumlah_hadir }}</td>
                            <td class="text-center">{{ number_format($k->proporsi_pendaftar, 1) }}%</td>
                            <td class="text-center">{{ $k->dokumentasi_count }}</td>
                            <td class="text-center">{{ $k->peserta ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">
                                Tidak ada kegiatan tercatat pada tahun {{ $tahun }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($kegiatanTahun->isNotEmpty())
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="3" class="text-end">Total Tahun {{ $tahun }}</td>
                            <td class="text-center">{{ $totalPendaftarTahun }}</td>
                            <td class="text-center">{{ $totalHadirTahun }}</td>
                            <td class="text-center">{{ $totalPendaftarTahun > 0 ? '100.0%' : '0.0%' }}</td>
                            <td class="text-center">{{ $kegiatanTahun->sum('dokumentasi_count') }}</td>
                            <td class="text-center">{{ $totalPesertaLamaTahun }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        <p class="small text-muted mt-2 mb-0">
            Catatan: <em>Proporsi</em> menyatakan proporsi pendaftar antar kegiatan pada tahun {{ $tahun }}. Kolom <em>Peserta Lama</em> berasal dari <code>kegiatan.peserta</code> (input manual historis) dan terpisah dari jumlah pendaftar internal maupun jumlah hadir.
        </p>

        @include('admin.laporan._ttd')
    </div>

@endsection
