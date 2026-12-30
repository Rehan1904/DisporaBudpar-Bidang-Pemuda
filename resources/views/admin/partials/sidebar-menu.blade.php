<ul class="admin-nav">
    <li>
        <a href="{{ route('admin.dashboard') }}"
           class="admin-nav-link {{ request()->is('admin/dashboard') || request()->is('admin') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
        </a>
    </li>

    <li class="admin-nav-label">Konten Website</li>

    <li>
        <a href="{{ route('admin.anggota.index') }}"
           class="admin-nav-link {{ request()->is('admin/anggota*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> <span>Anggota</span>
        </a>
    </li>
    <li>
        <a href="{{ route('admin.kegiatan.index') }}"
           class="admin-nav-link {{ request()->is('admin/kegiatan*') ? 'active' : '' }}">
            <i class="bi bi-calendar-event"></i> <span>Kegiatan</span>
        </a>
    </li>
    <li>
        <a href="{{ route('admin.dokumentasi.index') }}"
           class="admin-nav-link {{ request()->is('admin/dokumentasi*') ? 'active' : '' }}">
            <i class="bi bi-images"></i> <span>Dokumentasi</span>
        </a>
    </li>
    @if (auth()->check() && auth()->user()->isAdmin())
        <li>
            <a href="{{ route('admin.tentang.edit') }}"
               class="admin-nav-link {{ request()->is('admin/tentang*') ? 'active' : '' }}">
                <i class="bi bi-info-circle"></i> <span>Halaman Tentang</span>
            </a>
        </li>
    @endif
    <li>
        <a href="{{ route('admin.pendaftaran.index') }}"
           class="admin-nav-link {{ request()->is('admin/pendaftaran*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i> <span>Data Pendaftar</span>
        </a>
    </li>

    <li class="admin-nav-label">Laporan</li>

    <li>
        <a href="{{ route('admin.laporan.index') }}"
           class="admin-nav-link {{ request()->routeIs('admin.laporan.index') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph"></i> <span>Ringkasan Laporan</span>
        </a>
    </li>
    <li>
        <a href="{{ route('admin.laporan.anggota') }}"
           class="admin-nav-link {{ request()->routeIs('admin.laporan.anggota') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-person"></i> <span>Laporan Anggota</span>
        </a>
    </li>
    <li>
        <a href="{{ route('admin.laporan.kegiatan') }}"
           class="admin-nav-link {{ request()->routeIs('admin.laporan.kegiatan') ? 'active' : '' }}">
            <i class="bi bi-calendar2-week"></i> <span>Laporan Kegiatan</span>
        </a>
    </li>
    <li>
        <a href="{{ route('admin.laporan.pendaftar') }}"
           class="admin-nav-link {{ request()->routeIs('admin.laporan.pendaftar') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill"></i> <span>Laporan Pendaftar</span>
        </a>
    </li>
    <li>
        <a href="{{ route('admin.laporan.kehadiran') }}"
           class="admin-nav-link {{ request()->routeIs('admin.laporan.kehadiran') ? 'active' : '' }}">
            <i class="bi bi-card-checklist"></i> <span>Daftar Hadir</span>
        </a>
    </li>
    <li>
        <a href="{{ route('admin.laporan.partisipasi') }}"
           class="admin-nav-link {{ request()->routeIs('admin.laporan.partisipasi') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i> <span>Laporan Partisipasi</span>
        </a>
    </li>
    <li>
        <a href="{{ route('admin.laporan.dokumentasi') }}"
           class="admin-nav-link {{ request()->routeIs('admin.laporan.dokumentasi') ? 'active' : '' }}">
            <i class="bi bi-images"></i> <span>Laporan Dokumentasi</span>
        </a>
    </li>
    <li>
        <a href="{{ route('admin.laporan.tahunan') }}"
           class="admin-nav-link {{ request()->routeIs('admin.laporan.tahunan') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i> <span>Rekap Tahunan</span>
        </a>
    </li>

    <li class="admin-nav-label">Akun</li>

    @if (auth()->check() && auth()->user()->isAdmin())
        <li>
            <a href="{{ route('admin.pengguna.index') }}"
               class="admin-nav-link {{ request()->is('admin/pengguna*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> <span>Kelola Pengguna</span>
            </a>
        </li>
    @endif

    <li>
        <a href="{{ route('admin.profil.edit') }}"
           class="admin-nav-link {{ request()->is('admin/profil*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> <span>Profil Saya</span>
        </a>
    </li>
</ul>