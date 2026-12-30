@extends('layouts.app')

@section('title', 'Daftar ' . $kegiatan->nama . ' - Portal Pemuda Banjarbaru')

@push('styles')
<style>
    @media print {
        nav, footer, .no-print {
            display: none !important;
        }
        body {
            background: #fff !important;
        }
        .print-bukti {
            box-shadow: none !important;
            border: 1px solid #333 !important;
        }
    }
</style>
@endpush

@section('content')

    @php
        $tipeAktif = old('tipe_pendaftaran', 'individu');
        $oldAnggota = old('anggota', [
            ['nama' => '', 'no_hp' => '', 'asal_instansi' => ''],
            ['nama' => '', 'no_hp' => '', 'asal_instansi' => ''],
        ]);
        if (!is_array($oldAnggota) || count($oldAnggota) < 2) {
            $oldAnggota = [
                ['nama' => '', 'no_hp' => '', 'asal_instansi' => ''],
                ['nama' => '', 'no_hp' => '', 'asal_instansi' => ''],
            ];
        }
    @endphp

    {{-- BREADCRUMB --}}
    <section class="bg-light no-print">
        <div class="container py-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('pendaftaran.index') }}">Pendaftaran</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('kegiatan.show', $kegiatan->id) }}">{{ \Illuminate\Support\Str::limit($kegiatan->nama, 35) }}</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Formulir Pendaftaran</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                {{-- Kolom Kiri: Formulir --}}
                <div class="col-lg-8">
                    <h1 class="section-title h3 mb-2">Formulir Pendaftaran</h1>
                    <p class="text-muted mb-4">{{ $kegiatan->nama }}</p>

                    {{-- NOTIFIKASI BERHASIL --}}
                    @if (session('registrasi_berhasil'))
                        @php $reg = session('registrasi_berhasil'); @endphp
                        <div class="alert alert-success border-0 shadow-sm mb-4 print-bukti" role="alert">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-check-circle-fill fs-4 mt-1 no-print"></i>
                                <div class="w-100">
                                    <h5 class="fw-bold mb-1">Pendaftaran Berhasil Disimpan!</h5>
                                    <p class="small mb-2">Simpan kode registrasi berikut sebagai bukti pendaftaran Anda:</p>

                                    @if (empty($reg['anggota_tim']) || count($reg['anggota_tim']) <= 1)
                                        <div class="bg-white border rounded px-3 py-2 d-inline-flex align-items-center gap-3 mb-2">
                                            <div>
                                                <span class="small text-muted d-block">Kode Registrasi</span>
                                                <span class="fs-5 fw-bold text-primary">{{ $reg['kode'] }}</span>
                                            </div>
                                            <button type="button" class="btn btn-outline-primary btn-sm no-print btn-salin-kode"
                                                    data-kode="{{ $reg['kode'] }}">
                                                <i class="bi bi-clipboard me-1"></i> Salin Kode
                                            </button>
                                        </div>
                                    @elseif (!empty($reg['kode_kelompok']))
                                        <div class="bg-white border rounded px-3 py-2 d-inline-flex align-items-center gap-3 mb-2">
                                            <div>
                                                <span class="small text-muted d-block">Kode Kelompok Tim</span>
                                                <span class="fs-6 fw-bold text-primary">{{ $reg['kode_kelompok'] }}</span>
                                            </div>
                                        </div>
                                    @endif

                                    <ul class="list-unstyled small mb-2">
                                        @if (!empty($reg['nama']))
                                            <li><strong>Nama Peserta:</strong> {{ $reg['nama'] }}</li>
                                        @endif
                                        <li><strong>Kegiatan:</strong> {{ $reg['kegiatan'] }}</li>
                                        <li><strong>Tipe Pendaftaran:</strong> {{ $reg['tipe'] }}@if(!empty($reg['nama_tim'])) — {{ $reg['nama_tim'] }}@endif</li>
                                        <li><strong>Waktu Daftar:</strong> {{ $reg['waktu'] }}</li>
                                    </ul>

                                    @if (!empty($reg['anggota_tim']) && count($reg['anggota_tim']) > 1)
                                        <div class="bg-white border rounded p-2 mb-2 small">
                                            <div class="fw-semibold mb-1">Kode Registrasi Seluruh Anggota Tim ({{ $reg['nama_tim'] }}):</div>
                                            <ul class="list-unstyled mb-0">
                                                @foreach ($reg['anggota_tim'] as $ang)
                                                    <li class="d-flex justify-content-between align-items-center py-1 border-top">
                                                        <span>{{ $ang['nama'] }}</span>
                                                        <span class="d-flex align-items-center gap-2">
                                                            <strong class="text-primary">{{ $ang['kode'] }}</strong>
                                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 no-print btn-salin-kode"
                                                                    data-kode="{{ $ang['kode'] }}">
                                                                Salin
                                                            </button>
                                                        </span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <div class="d-flex flex-wrap gap-2 mt-2 no-print">
                                        <button type="button" class="btn btn-success btn-sm" onclick="window.print()">
                                            <i class="bi bi-printer me-1"></i> Cetak / Simpan Bukti
                                        </button>
                                        <a href="{{ route('cek-pendaftaran.index') }}" class="btn btn-outline-success btn-sm">
                                            <i class="bi bi-search me-1"></i> Cek Pendaftaran
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger no-print" role="alert">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger no-print" role="alert">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            <strong>Pendaftaran belum dapat disimpan.</strong>
                            <ul class="mb-0 mt-1 small">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($kegiatan->is_pendaftaran_dibuka)
                        <div class="card border-0 shadow-sm no-print">
                            <div class="card-body p-4">
                                <form method="POST" action="{{ route('kegiatan.daftar.store', $kegiatan->id) }}" novalidate>
                                    @csrf

                                    {{-- Honeypot anti-spam --}}
                                    <div class="d-none" aria-hidden="true">
                                        <label for="website">Website</label>
                                        <input type="text" name="website" id="website" value="" tabindex="-1" autocomplete="off">
                                    </div>

                                    {{-- PILIHAN TIPE PENDAFTARAN --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold d-block">Pilih Jenis Pendaftaran</label>
                                        <div class="btn-group w-100" role="group" aria-label="Jenis Pendaftaran">
                                            <input type="radio" class="btn-check" name="tipe_pendaftaran" id="tipeIndividu"
                                                   value="individu" {{ $tipeAktif !== 'beregu' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-primary" for="tipeIndividu">
                                                <i class="bi bi-person me-1"></i> Individu (1 Orang)
                                            </label>

                                            <input type="radio" class="btn-check" name="tipe_pendaftaran" id="tipeBeregu"
                                                   value="beregu" {{ $tipeAktif === 'beregu' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-primary" for="tipeBeregu">
                                                <i class="bi bi-people me-1"></i> Beregu / Tim (Sekaligus)
                                            </label>
                                        </div>
                                    </div>

                                    {{-- BAGIAN INDIVIDU --}}
                                    <div id="sectionIndividu" class="{{ $tipeAktif === 'beregu' ? 'd-none' : '' }}">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="ind_nama" class="form-label fw-semibold">
                                                    Nama Lengkap Peserta <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" name="nama" id="ind_nama" value="{{ old('nama') }}"
                                                       class="form-control @error('nama') is-invalid @enderror"
                                                       placeholder="Sesuai identitas diri">
                                                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label for="ind_no_hp" class="form-label fw-semibold">
                                                    Nomor HP / WhatsApp <span class="text-danger">*</span>
                                                </label>
                                                <input type="tel" name="no_hp" id="ind_no_hp" value="{{ old('no_hp') }}"
                                                       class="form-control @error('no_hp') is-invalid @enderror"
                                                       placeholder="Contoh: 081234567890">
                                                @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>

                                            <div class="col-12">
                                                <label for="ind_nama_tim" class="form-label fw-semibold">
                                                    Nama Tim <span class="text-muted fw-normal">(opsional, jika menyusul tim yang sudah ada)</span>
                                                </label>
                                                <input type="text" name="nama_tim" id="ind_nama_tim" value="{{ old('nama_tim') }}"
                                                       class="form-control @error('nama_tim') is-invalid @enderror"
                                                       placeholder="Kosongkan jika lomba individu">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- BAGIAN BEREGU (MULTI-ANGGOTA SEKALIGUS) --}}
                                    <div id="sectionBeregu" class="{{ $tipeAktif !== 'beregu' ? 'd-none' : '' }}">
                                        <div class="alert alert-light border small mb-3">
                                            <i class="bi bi-info-circle text-primary me-1"></i>
                                            Seluruh anggota dalam satu tim akan disimpan dalam <strong>satu kali pengiriman</strong> dengan kode kelompok yang sama, dan setiap anggota tetap mendapatkan <strong>kode registrasi (`REG-xxxx`) sendiri</strong>.
                                        </div>

                                        <div class="mb-3">
                                            <label for="tim_nama" class="form-label fw-semibold">
                                                Nama Tim <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="nama_tim" id="tim_nama" value="{{ old('nama_tim') }}"
                                                   class="form-control @error('nama_tim') is-invalid @enderror"
                                                   placeholder="Contoh: Tim Garuda Banjarbaru">
                                            @error('nama_tim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="form-label fw-semibold mb-0">
                                                Daftar Anggota Tim <span class="text-danger">*</span>
                                                <span class="text-muted fw-normal small">(minimal 2 orang)</span>
                                            </label>
                                            <button type="button" class="btn btn-sm btn-outline-primary" id="btnTambahAnggota">
                                                <i class="bi bi-plus-lg me-1"></i> Tambah Anggota
                                            </button>
                                        </div>

                                        <div id="daftarAnggotaTim" class="d-flex flex-column gap-2 mb-2">
                                            @foreach ($oldAnggota as $idx => $ang)
                                                <div class="border rounded p-3 bg-light anggota-row">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="small fw-semibold text-primary label-anggota">Anggota {{ $idx + 1 }}</span>
                                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-hapus-anggota">
                                                            <i class="bi bi-x-lg"></i> Hapus
                                                        </button>
                                                    </div>
                                                    <div class="row g-2">
                                                        <div class="col-md-5">
                                                            <input type="text" name="anggota[{{ $idx }}][nama]"
                                                                   value="{{ $ang['nama'] ?? '' }}"
                                                                   class="form-control form-control-sm"
                                                                   placeholder="Nama lengkap anggota *">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="tel" name="anggota[{{ $idx }}][no_hp]"
                                                                   value="{{ $ang['no_hp'] ?? '' }}"
                                                                   class="form-control form-control-sm"
                                                                   placeholder="No. HP / WA *">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <input type="text" name="anggota[{{ $idx }}][asal_instansi]"
                                                                   value="{{ $ang['asal_instansi'] ?? '' }}"
                                                                   class="form-control form-control-sm"
                                                                   placeholder="Instansi (opsional)">
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    {{-- DATA KONTAK BERSAMA --}}
                                    <div class="row g-3 mt-1">
                                        <div class="col-md-6">
                                            <label for="email" class="form-label fw-semibold">
                                                Email Aktif <span class="text-danger">*</span>
                                                <span class="text-muted fw-normal small" id="emailHint">(kontak peserta/tim)</span>
                                            </label>
                                            <input type="email" name="email" id="email" value="{{ old('email') }}"
                                                   class="form-control @error('email') is-invalid @enderror"
                                                   placeholder="nama@contoh.com" required>
                                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="asal_instansi" class="form-label fw-semibold">
                                                Asal Instansi / Sekolah / Komunitas <span class="text-muted fw-normal">(opsional)</span>
                                            </label>
                                            <input type="text" name="asal_instansi" id="asal_instansi" value="{{ old('asal_instansi') }}"
                                                   class="form-control @error('asal_instansi') is-invalid @enderror"
                                                   placeholder="Contoh: SMAN 1 Banjarbaru">
                                            @error('asal_instansi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <div class="col-12">
                                            <label for="catatan" class="form-label fw-semibold">
                                                Catatan Tambahan <span class="text-muted fw-normal">(opsional)</span>
                                            </label>
                                            <textarea name="catatan" id="catatan" rows="2"
                                                      class="form-control @error('catatan') is-invalid @enderror"
                                                      placeholder="Keterangan tambahan jika diperlukan">{{ old('catatan') }}</textarea>
                                            @error('catatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <div class="col-12">
                                            <div class="border rounded bg-light p-3 small text-muted mb-2">
                                                <i class="bi bi-shield-check text-primary me-1"></i>
                                                <strong>Pemberitahuan Privasi:</strong> Data nama, email, nomor HP, dan keterangan pendaftaran hanya disimpan untuk administrasi kegiatan Bidang Pemuda Disporabudpar Kota Banjarbaru serta hanya dapat diakses oleh pegawai berwenang. Identitas pendaftar tidak ditampilkan kepada publik.
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input @error('persetujuan_data') is-invalid @enderror"
                                                       type="checkbox" value="1" id="persetujuan_data" name="persetujuan_data"
                                                       {{ old('persetujuan_data') ? 'checked' : '' }} required>
                                                <label class="form-check-label small" for="persetujuan_data">
                                                    Saya menyatakan data yang diisi benar dan menyetujui penggunaannya untuk administrasi kegiatan ini. <span class="text-danger">*</span>
                                                </label>
                                                @error('persetujuan_data')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-wrap gap-2 mt-4">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="bi bi-send me-1"></i> Kirim Pendaftaran
                                        </button>
                                        <a href="{{ route('kegiatan.show', $kegiatan->id) }}" class="btn btn-outline-secondary btn-lg">
                                            Kembali
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4 text-center">
                                @if ($kegiatan->buka_pendaftaran)
                                    <span class="badge bg-secondary mb-3">
                                        <i class="bi bi-lock me-1"></i>Pendaftaran Ditutup
                                    </span>
                                    <h5 class="fw-bold mb-2">Pendaftaran Telah Berakhir</h5>
                                    <p class="text-muted small mb-4">
                                        @if ($kegiatan->batas_pendaftaran)
                                            Batas pendaftaran untuk kegiatan ini berakhir pada
                                            <strong>{{ $kegiatan->batas_pendaftaran->translatedFormat('d F Y') }}</strong>.
                                        @else
                                            Batas pendaftaran belum ditentukan sehingga formulir pendaftaran belum dapat diisi.
                                        @endif
                                    </p>
                                @else
                                    <span class="badge bg-light text-dark border mb-3">
                                        <i class="bi bi-info-circle me-1"></i>Tidak Membuka Pendaftaran
                                    </span>
                                    <h5 class="fw-bold mb-2">Pendaftaran Online Tidak Aktif</h5>
                                    <p class="text-muted small mb-4">
                                        Kegiatan ini saat ini tidak membuka formulir pendaftaran online melalui portal.
                                    </p>
                                @endif
                                <a href="{{ route('pendaftaran.index') }}" class="btn btn-outline-primary">
                                    <i class="bi bi-arrow-left me-1"></i> Lihat Kegiatan Lain yang Dibuka
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Kolom Kanan: Ringkasan Kegiatan --}}
                <div class="col-lg-4 no-print">
                    <div class="card border-0 shadow-sm">
                        <img src="{{ $kegiatan->gambar_url }}" alt="{{ $kegiatan->nama }}"
                             class="card-img-top" style="height: 180px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Ringkasan Kegiatan</h5>
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-2">
                                    <i class="bi bi-calendar-event text-primary me-2"></i>
                                    <strong>Tanggal Kegiatan:</strong><br>
                                    <span class="text-muted">{{ $kegiatan->tanggal->translatedFormat('d F Y') }}</span>
                                </li>
                                @if ($kegiatan->lokasi)
                                    <li class="mb-2">
                                        <i class="bi bi-geo-alt text-primary me-2"></i>
                                        <strong>Lokasi:</strong><br>
                                        <span class="text-muted">{{ $kegiatan->lokasi }}</span>
                                    </li>
                                @endif
                                @if ($kegiatan->penyelenggara)
                                    <li class="mb-2">
                                        <i class="bi bi-person-badge text-primary me-2"></i>
                                        <strong>Penyelenggara:</strong><br>
                                        <span class="text-muted">{{ $kegiatan->penyelenggara }}</span>
                                    </li>
                                @endif
                                @if ($kegiatan->batas_pendaftaran)
                                    <li class="mb-2">
                                        <i class="bi bi-calendar-x text-primary me-2"></i>
                                        <strong>Batas Pendaftaran:</strong><br>
                                        <span class="text-muted">{{ $kegiatan->batas_pendaftaran->translatedFormat('d F Y') }}</span>
                                    </li>
                                @endif
                                <li class="mb-0">
                                    <i class="bi bi-people text-primary me-2"></i>
                                    <strong>Jumlah Pendaftar Saat Ini:</strong><br>
                                    <span class="text-muted">{{ $kegiatan->pendaftar_count }} orang</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <a href="{{ route('kegiatan.show', $kegiatan->id) }}" class="btn btn-outline-primary w-100 mt-3">
                        <i class="bi bi-arrow-left me-1"></i> Detail Kegiatan
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Toggle Individu / Beregu & disable hidden inputs agar tidak bentrok nama_tim
        var radioInd = document.getElementById('tipeIndividu');
        var radioReg = document.getElementById('tipeBeregu');
        var secInd = document.getElementById('sectionIndividu');
        var secReg = document.getElementById('sectionBeregu');

        function setDisabled(container, disabled) {
            if (!container) return;
            container.querySelectorAll('input, textarea, select').forEach(function (el) {
                el.disabled = disabled;
            });
        }

        function syncMode() {
            if (!radioInd || !radioReg || !secInd || !secReg) return;
            var isBeregu = radioReg.checked;
            secInd.classList.toggle('d-none', isBeregu);
            secReg.classList.toggle('d-none', !isBeregu);
            setDisabled(secInd, isBeregu);
            setDisabled(secReg, !isBeregu);
        }

        if (radioInd && radioReg) {
            radioInd.addEventListener('change', syncMode);
            radioReg.addEventListener('change', syncMode);
            syncMode();
        }

        // Dynamic tambah / hapus baris anggota tim
        var container = document.getElementById('daftarAnggotaTim');
        var btnTambah = document.getElementById('btnTambahAnggota');

        function reindexRows() {
            if (!container) return;
            var rows = container.querySelectorAll('.anggota-row');
            rows.forEach(function (row, idx) {
                var label = row.querySelector('.label-anggota');
                if (label) label.textContent = 'Anggota ' + (idx + 1);
                row.querySelectorAll('input').forEach(function (input) {
                    input.name = input.name.replace(/anggota\[\d+\]/, 'anggota[' + idx + ']');
                });
                var btnHapus = row.querySelector('.btn-hapus-anggota');
                if (btnHapus) btnHapus.disabled = rows.length <= 2;
            });
        }

        if (btnTambah && container) {
            btnTambah.addEventListener('click', function () {
                var rows = container.querySelectorAll('.anggota-row');
                if (rows.length >= 30) return;
                var idx = rows.length;
                var div = document.createElement('div');
                div.className = 'border rounded p-3 bg-light anggota-row';
                div.innerHTML =
                    '<div class="d-flex justify-content-between align-items-center mb-2">' +
                        '<span class="small fw-semibold text-primary label-anggota">Anggota ' + (idx + 1) + '</span>' +
                        '<button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-hapus-anggota">' +
                            '<i class="bi bi-x-lg"></i> Hapus' +
                        '</button>' +
                    '</div>' +
                    '<div class="row g-2">' +
                        '<div class="col-md-5">' +
                            '<input type="text" name="anggota[' + idx + '][nama]" class="form-control form-control-sm" placeholder="Nama lengkap anggota *">' +
                        '</div>' +
                        '<div class="col-md-3">' +
                            '<input type="tel" name="anggota[' + idx + '][no_hp]" class="form-control form-control-sm" placeholder="No. HP / WA *">' +
                        '</div>' +
                        '<div class="col-md-4">' +
                            '<input type="text" name="anggota[' + idx + '][asal_instansi]" class="form-control form-control-sm" placeholder="Instansi (opsional)">' +
                        '</div>' +
                    '</div>';
                container.appendChild(div);
                reindexRows();
            });

            container.addEventListener('click', function (e) {
                var btn = e.target.closest('.btn-hapus-anggota');
                if (!btn) return;
                var rows = container.querySelectorAll('.anggota-row');
                if (rows.length <= 2) return;
                btn.closest('.anggota-row').remove();
                reindexRows();
            });

            reindexRows();
        }

        // Salin kode registrasi
        document.querySelectorAll('.btn-salin-kode').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var kode = btn.getAttribute('data-kode');
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(kode).then(function () {
                        var asli = btn.innerHTML;
                        btn.innerHTML = '<i class="bi bi-check-lg me-1"></i>Tersalin';
                        setTimeout(function () { btn.innerHTML = asli; }, 2000);
                    });
                } else {
                    window.prompt('Salin kode registrasi:', kode);
                }
            });
        });
    });
</script>
@endpush
