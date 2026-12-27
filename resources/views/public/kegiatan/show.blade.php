@extends('layouts.app')

@section('title', $kegiatan->nama . ' - Portal Pemuda Banjarbaru')

@section('content')

    {{-- BREADCRUMB --}}
    <section class="bg-light">
        <div class="container py-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('kegiatan.index') }}">Kegiatan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($kegiatan->nama, 40) }}</li>
                </ol>
            </nav>
        </div>
    </section>

    {{-- FOTO UTAMA --}}
    <section class="py-4">
        <div class="container">
            <img src="{{ $kegiatan->gambar_url }}"
                 alt="{{ $kegiatan->nama }}"
                 class="img-fluid rounded shadow-sm w-100 mb-4"
                 style="max-height: 480px; object-fit: cover;">
        </div>
    </section>

    {{-- INFORMASI KEGIATAN --}}
    <section class="pb-5">
        <div class="container">
            <div class="row g-4">
                {{-- Kolom kiri --}}
                <div class="col-lg-8">
                    <h1 class="section-title mb-3">{{ $kegiatan->nama }}</h1>

                    <p class="text-muted mb-4">{{ $kegiatan->deskripsi_lengkap }}</p>

                    {{-- DOKUMENTASI KEGIATAN --}}
                    @if ($kegiatan->dokumentasi->isNotEmpty())
                        <h4 class="fw-bold mb-3">Dokumentasi Kegiatan</h4>
                        <div class="row g-3">
                            @foreach ($kegiatan->dokumentasi as $i => $dok)
                                <div class="col-6 col-md-4">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#modalFoto" data-img="{{ $dok->gambar_url }}">
                                        <img src="{{ $dok->gambar_url }}"
                                             class="img-fluid rounded shadow-sm w-100"
                                             alt="Dokumentasi {{ $i + 1 }}"
                                             style="height: 150px; object-fit: cover;">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Kolom kanan --}}
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Informasi Kegiatan</h5>
                            <ul class="list-unstyled mb-0 small">
                                <li class="mb-3">
                                    <i class="bi bi-calendar-event text-primary me-2"></i>
                                    <strong>Tanggal</strong><br>
                                    <span class="text-muted">{{ $kegiatan->tanggal->translatedFormat('d F Y') }}</span>
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-geo-alt text-primary me-2"></i>
                                    <strong>Lokasi</strong><br>
                                    <span class="text-muted">{{ $kegiatan->lokasi }}</span>
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-person-badge text-primary me-2"></i>
                                    <strong>Penyelenggara</strong><br>
                                    <span class="text-muted">{{ $kegiatan->penyelenggara }}</span>
                                </li>
                                <li class="mb-0">
                                    <i class="bi bi-people text-primary me-2"></i>
                                    <strong>Jumlah Peserta</strong><br>
                                    <span class="text-muted">{{ $kegiatan->peserta }} orang</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mt-3">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Status Pendaftaran</h5>

                            @if ($kegiatan->is_pendaftaran_dibuka)
                                <span class="badge bg-success mb-2">
                                    <i class="bi bi-unlock me-1"></i>Pendaftaran Dibuka
                                </span>
                                <p class="small text-muted mb-2">
                                    <i class="bi bi-calendar-x me-1"></i>
                                    Batas pendaftaran: <strong>{{ $kegiatan->batas_pendaftaran->translatedFormat('d F Y') }}</strong>
                                </p>
                                @if ($kegiatan->sisa_hari_pendaftaran === 0)
                                    <p class="small text-danger fw-semibold mb-3">
                                        <i class="bi bi-exclamation-triangle me-1"></i>Hari terakhir pendaftaran!
                                    </p>
                                @elseif ($kegiatan->sisa_hari_pendaftaran === 1)
                                    <p class="small text-warning fw-semibold mb-3">
                                        <i class="bi bi-clock me-1"></i>Tersisa 1 hari lagi
                                    </p>
                                @else
                                    <p class="small text-muted mb-3">
                                        Tersisa {{ $kegiatan->sisa_hari_pendaftaran }} hari lagi
                                    </p>
                                @endif
                                <a href="{{ route('kegiatan.daftar', $kegiatan->id) }}" class="btn btn-primary w-100">
                                    <i class="bi bi-pencil-square me-1"></i> Daftar Sekarang
                                </a>
                            @elseif ($kegiatan->buka_pendaftaran)
                                <span class="badge bg-secondary mb-2">
                                    <i class="bi bi-lock me-1"></i>Pendaftaran Ditutup
                                </span>
                                <p class="small text-muted mb-0">
                                    @if ($kegiatan->batas_pendaftaran)
                                        Batas pendaftaran telah berakhir pada
                                        <strong>{{ $kegiatan->batas_pendaftaran->translatedFormat('d F Y') }}</strong>.
                                    @else
                                        Batas pendaftaran belum ditentukan sehingga formulir belum dibuka.
                                    @endif
                                </p>
                            @else
                                <span class="badge bg-light text-dark border mb-2">
                                    <i class="bi bi-info-circle me-1"></i>Tidak Membuka Pendaftaran Online
                                </span>
                                <p class="small text-muted mb-0">
                                    Kegiatan ini tidak membuka pendaftaran online melalui portal.
                                </p>
                            @endif
                        </div>
                    </div>

                    <a href="{{ route('kegiatan.index') }}" class="btn btn-outline-primary w-100 mt-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kegiatan
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- KEGIATAN LAINNYA --}}
    @if ($lainnya->isNotEmpty())
        <section class="py-5 bg-light">
            <div class="container">
                <h3 class="section-title mb-4">Kegiatan Lainnya</h3>
                <div class="row g-4">
                    @foreach ($lainnya as $k)
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <img src="{{ $k->gambar_url }}"
                                     class="card-img-top"
                                     alt="{{ $k->nama }}"
                                     style="height: 160px; object-fit: cover;">
                                <div class="card-body">
                                    <h6 class="fw-semibold mb-2">{{ $k->nama }}</h6>
                                    <p class="text-muted small mb-2">
                                        <i class="bi bi-calendar me-1"></i>
                                        {{ $k->tanggal->translatedFormat('d F Y') }}
                                    </p>
                                    <a href="{{ route('kegiatan.show', $k->id) }}"
                                       class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- MODAL FOTO --}}
    <div class="modal fade" id="modalFoto" tabindex="-1" aria-labelledby="modalFotoLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalFotoLabel">Dokumentasi Kegiatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalFotoImg" src="" class="img-fluid rounded" alt="Dokumentasi">
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalFoto = document.getElementById('modalFoto');
        if (modalFoto) {
            modalFoto.addEventListener('show.bs.modal', function (event) {
                var trigger = event.relatedTarget;
                var imgSrc = trigger.getAttribute('data-img');
                modalFoto.querySelector('#modalFotoImg').src = imgSrc;
            });
        }
    });
</script>
@endpush