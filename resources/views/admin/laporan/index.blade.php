@extends('admin.layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
        <div>
            <h2 class="h4 fw-bold mb-1">Pusat Laporan</h2>
            <p class="text-muted small mb-0">
                Daftar modul laporan khusus administrator Portal Pemuda Banjarbaru (siap cetak melalui browser).
            </p>
        </div>
    </div>

    <div class="alert alert-light border small mb-4 no-print">
        <i class="bi bi-info-circle text-primary me-1"></i>
        <strong>Catatan cetak:</strong> Setiap modul laporan dirancang menggunakan format cetak HTML (<code>@media print</code>).
        Saat mencetak, gunakan dialog cetak browser untuk memilih <em>Simpan sebagai PDF</em> atau mencetak ke kertas, dan nonaktifkan opsi <em>Header &amp; Footer</em> browser agar tampilan lebih rapi.
    </div>

    <div class="row g-3">
        @foreach ($daftarLaporan as $lap)
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <div class="admin-stat-icon bg-{{ $lap['warna'] }}-subtle text-{{ $lap['warna'] }}-emphasis">
                                <i class="bi {{ $lap['icon'] }}"></i>
                            </div>
                            <span class="badge bg-secondary-subtle text-secondary-emphasis">
                                Laporan {{ $lap['nomor'] }}
                            </span>
                        </div>

                        <h3 class="h6 fw-bold mb-2">{{ $lap['judul'] }}</h3>
                        <p class="text-muted small mb-4">{{ $lap['deskripsi'] }}</p>

                        <div class="mt-auto">
                            @if ($lap['route'])
                                <a href="{{ $lap['route'] }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-file-earmark-text me-1"></i> Buka Laporan
                                </a>
                            @else
                                <button type="button" class="btn btn-outline-secondary btn-sm" disabled>
                                    <i class="bi bi-hourglass-split me-1"></i> Tahap Berikutnya
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

@endsection
