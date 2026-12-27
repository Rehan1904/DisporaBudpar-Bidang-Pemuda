<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Portal Pemuda Banjarbaru</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>
<body>

    {{-- SIDEBAR DESKTOP --}}
    <aside class="admin-sidebar d-none d-lg-flex flex-column">
        <div class="admin-sidebar-brand">
            <i class="bi bi-shield-lock me-2"></i>
            <div>
                <div class="fw-bold">Admin Panel</div>
                <small class="text-white-50">Portal Pemuda Banjarbaru</small>
            </div>
        </div>
        <div class="admin-sidebar-body">
            @include('admin.partials.sidebar-menu')
        </div>
        <div class="admin-sidebar-footer">
            <a href="{{ url('/') }}" target="_blank" class="text-white-50 text-decoration-none small">
                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Website Publik
            </a>
        </div>
    </aside>

    {{-- SIDEBAR MOBILE (OFFCANVAS) --}}
    <div class="offcanvas offcanvas-start admin-offcanvas" tabindex="-1" id="adminSidebarMobile">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title text-white mb-0">
                <i class="bi bi-shield-lock me-2"></i> Admin Panel
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            @include('admin.partials.sidebar-menu')
        </div>
    </div>

    {{-- KONTEN UTAMA --}}
    <div class="admin-main">
        {{-- TOPBAR --}}
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#adminSidebarMobile">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="h5 mb-0 fw-semibold">@yield('page-title', 'Dashboard')</h1>
            </div>

            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2"
                        data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i>
                    <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li class="px-3 py-1">
                        <span class="badge {{ auth()->user()->isAdmin() ? 'bg-primary-subtle text-primary-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                            {{ auth()->user()->role_label }}
                        </span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{ url('/admin/profil') }}">
                            <i class="bi bi-person me-2"></i>Profil Saya
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        {{-- FLASH MESSAGE --}}
        <main class="admin-content">
            @if (session('sukses'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('sukses') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>