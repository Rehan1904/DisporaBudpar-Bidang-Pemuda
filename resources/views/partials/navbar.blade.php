<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex flex-column" href="{{ url('/') }}">
            <span class="fw-bold text-primary">Portal Pemuda Banjarbaru</span>
            <small class="text-muted" style="font-size: 0.7rem;">Bidang Pemuda Disporabudpar Kota Banjarbaru</small>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublic"
                aria-controls="navbarPublic" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarPublic">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active fw-semibold' : '' }}" href="{{ url('/') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('anggota*') ? 'active fw-semibold' : '' }}" href="{{ route('anggota.index') }}">Daftar Anggota</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('kegiatan*') ? 'active fw-semibold' : '' }}" href="{{ route('kegiatan.index') }}">Kegiatan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('pendaftaran*') ? 'active fw-semibold' : '' }}" href="{{ route('pendaftaran.index') }}">Pendaftaran</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('dokumentasi*') ? 'active fw-semibold' : '' }}" href="{{ route('dokumentasi.index') }}">Dokumentasi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('tentang*') ? 'active fw-semibold' : '' }}" href="{{ route('tentang.index') }}">Tentang</a>
                </li>
            </ul>
        </div>
    </div>
</nav>