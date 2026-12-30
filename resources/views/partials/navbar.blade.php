@php
    $navbarLogo = \App\Models\Pengaturan::where('key', 'logo')->value('value');
@endphp

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
            @if($navbarLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($navbarLogo))
                <img src="{{ asset('storage/' . $navbarLogo) }}"
                     alt="Logo Bidang Pemuda"
                     style="height: 44px; width: auto; object-fit: contain;">
            @endif
            <div class="d-flex flex-column">
                <span class="fw-bold text-primary">Portal Pemuda Banjarbaru</span>
                <small class="text-muted" style="font-size: 0.7rem;">Bidang Pemuda Disporabudpar Kota Banjarbaru</small>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublic"
                aria-controls="navbarPublic" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarPublic">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active fw-semibold' : '' }}" href="{{ url('/') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('kegiatan*') ? 'active fw-semibold text-primary' : 'fw-semibold' }}" href="{{ route('kegiatan.index') }}">Kegiatan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('pendaftaran*') ? 'active fw-semibold text-primary' : 'fw-semibold' }}" href="{{ route('pendaftaran.index') }}">Pendaftaran</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('dokumentasi*') ? 'active fw-semibold' : '' }}" href="{{ route('dokumentasi.index') }}">Dokumentasi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('anggota*') ? 'active fw-semibold' : '' }}" href="{{ route('anggota.index') }}">Anggota</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('tentang*') ? 'active fw-semibold' : '' }}" href="{{ route('tentang.index') }}">Tentang</a>
                </li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a class="btn btn-sm {{ request()->is('cek-pendaftaran*') ? 'btn-primary' : 'btn-outline-primary' }} px-3" href="{{ route('cek-pendaftaran.index') }}">
                        <i class="bi bi-search me-1"></i>Cek Pendaftaran
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>