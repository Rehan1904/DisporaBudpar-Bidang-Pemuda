@extends('layouts.app')

@section('title', 'Dokumentasi - Portal Pemuda Banjarbaru')

@section('content')

    {{-- HEADER HALAMAN --}}
    <section class="bg-light py-5">
        <div class="container">
            <h1 class="section-title mb-2">Dokumentasi</h1>
            <p class="text-muted mb-0">Galeri foto kegiatan kepemudaan Bidang Pemuda Disporabudpar Kota Banjarbaru.</p>
        </div>
    </section>

    {{-- KONTEN --}}
    <section class="py-5">
        <div class="container">

            {{-- FILTER TAHUN --}}
            @if ($daftarTahun->isNotEmpty())
                <form method="GET" action="{{ route('dokumentasi.index') }}" class="row g-2 mb-4 align-items-center">
                    <div class="col-auto">
                        <label for="tahun" class="col-form-label fw-semibold">Filter Tahun:</label>
                    </div>
                    <div class="col-auto">
                        <select name="tahun" id="tahun" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Tahun</option>
                            @foreach ($daftarTahun as $th)
                                <option value="{{ $th }}" {{ ($tahun !== null && (int) $tahun === (int) $th) ? 'selected' : '' }}>
                                    {{ $th }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @if ($tahun !== null)
                        <div class="col-auto">
                            <a href="{{ route('dokumentasi.index') }}" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    @endif
                </form>
            @endif

            {{-- HASIL --}}
            @if ($dokumentasi->isEmpty())
                <div class="alert alert-warning">
                    Tidak ada dokumentasi untuk filter yang dipilih.
                </div>
            @else
                <p class="text-muted small mb-3">
                    Menampilkan {{ $dokumentasi->count() }} foto
                    @if ($tahun !== null)
                        untuk tahun {{ $tahun }}
                    @endif
                    .
                </p>

                <div class="row g-3">
                    @foreach ($dokumentasi as $dok)
                        <div class="col-6 col-md-4 col-lg-3">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#modalDok"
                               data-img="{{ $dok->gambar_url }}"
                               data-judul="{{ $dok->nama }}"
                               data-tanggal="{{ $dok->tanggal ? $dok->tanggal->translatedFormat('d F Y') : '' }}"
                               class="d-block text-decoration-none">
                                <div class="card border-0 shadow-sm h-100">
                                    <img src="{{ $dok->gambar_url }}"
                                         alt="{{ $dok->nama }}"
                                         class="card-img-top"
                                         style="height: 180px; object-fit: cover;">
                                    <div class="card-body py-2 px-3">
                                        <p class="small fw-semibold text-dark mb-1">{{ $dok->nama }}</p>
                                        <p class="small text-muted mb-0">
                                            <i class="bi bi-calendar me-1"></i>
                                            {{ $dok->tanggal ? $dok->tanggal->translatedFormat('d F Y') : '-' }}
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>

    {{-- MODAL DOKUMENTASI --}}
    <div class="modal fade" id="modalDok" tabindex="-1" aria-labelledby="modalDokLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title mb-0" id="modalDokLabel">Dokumentasi</h5>
                        <small class="text-muted" id="modalDokTanggal"></small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalDokImg" src="" class="img-fluid rounded" alt="Dokumentasi">
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalDok = document.getElementById('modalDok');
        if (modalDok) {
            modalDok.addEventListener('show.bs.modal', function (event) {
                var trigger = event.relatedTarget;
                modalDok.querySelector('#modalDokImg').src = trigger.getAttribute('data-img');
                modalDok.querySelector('#modalDokLabel').textContent = trigger.getAttribute('data-judul');
                modalDok.querySelector('#modalDokTanggal').textContent = trigger.getAttribute('data-tanggal');
            });
        }
    });
</script>
@endpush