@extends('admin.layouts.app')

@section('title', 'Edit Dokumentasi')
@section('page-title', 'Edit Dokumentasi')

@section('content')

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.dokumentasi.index') }}">Dokumentasi</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Edit Dokumentasi</h2>
            <p class="text-muted small mb-4">Perbarui data dokumentasi <strong>{{ $dokumentasi->nama ?? '(tanpa nama)' }}</strong>.</p>

            <form method="POST" action="{{ route('admin.dokumentasi.update', $dokumentasi) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.dokumentasi._form')

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.dokumentasi.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

@endsection