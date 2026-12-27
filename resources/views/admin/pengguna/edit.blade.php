@extends('admin.layouts.app')

@section('title', 'Edit Pengguna Internal')
@section('page-title', 'Edit Pengguna')

@section('content')

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.pengguna.index') }}">Kelola Pengguna</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Edit Akun: {{ $pengguna->name }}</h2>
            <form method="POST" action="{{ route('admin.pengguna.update', $pengguna) }}">
                @csrf
                @method('PUT')
                @include('admin.pengguna._form')
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

@endsection
