<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Portal Pemuda Banjarbaru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-login-body">

    <div class="admin-login-card card border-0 shadow-lg">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="admin-login-icon mb-3">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h1 class="h4 fw-bold mb-1">Admin Panel</h1>
                <p class="text-muted small mb-0">Portal Pemuda Banjarbaru</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('sukses'))
                <div class="alert alert-success py-2 small">
                    <i class="bi bi-check-circle me-1"></i>{{ session('sukses') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           class="form-control" placeholder="admin@disporabudpar.test" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" id="password"
                           class="form-control" placeholder="••••••••" required>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input">
                    <label for="remember" class="form-check-label small">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>

            <div class="text-center mt-4 small text-muted">
                <a href="{{ url('/') }}" class="text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Website Publik
                </a>
            </div>
        </div>
    </div>

</body>
</html>