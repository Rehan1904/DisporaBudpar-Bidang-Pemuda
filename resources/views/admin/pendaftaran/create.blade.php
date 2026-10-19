@extends('admin.layouts.app')

@section('title', 'Tambah Pendaftaran')
@section('page-title', 'Tambah Pendaftaran')

@section('content')

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.pendaftaran.index') }}">Pendaftaran</a></li>
            <li class="breadcrumb-item active">Tambah</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold mb-3">Tambah Pendaftaran Baru</h2>
            <p class="text-muted small mb-4">Isi data pendaftaran lomba. Kolom bertanda <span class="text-danger">*</span> wajib diisi.</p>

            <form method="POST" action="{{ route('admin.pendaftaran.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.pendaftaran._form')

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Simpan
                    </button>
                    <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

@endsection