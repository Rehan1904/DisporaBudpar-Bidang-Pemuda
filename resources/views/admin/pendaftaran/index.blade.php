@extends('admin.layouts.app')

@section('title', 'Pendaftaran')
@section('page-title', 'Pendaftaran')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Daftar Pendaftaran</h2>
            <p class="text-muted small mb-0">Kelola data pendaftaran lomba.</p>
        </div>
        <a href="{{ route('admin.pendaftaran.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pendaftaran
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.pendaftaran.index') }}" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <input type="text" name="q" value="{{ $search }}"
                           class="form-control" placeholder="Cari judul pendaftaran...">
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
                <div class="col-auto ms-auto text-muted small">
                    Total: <strong>{{ $pendaftaran->total() }}</strong> pendaftaran
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th style="width: 90px;">Poster</th>
                        <th>Judul Lomba</th>
                        <th>Kategori</th>
                        <th>Batas Pendaftaran</th>
                        <th>Status</th>
                        <th style="width: 160px;" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftaran as $i => $p)
                        <tr>
                            <td class="text-muted">{{ $pendaftaran->firstItem() + $i }}</td>
                            <td>
                                <img src="{{ $p->foto_url }}" alt="{{ $p->judul }}"
                                     class="rounded border"
                                     style="width: 70px; height: 45px; object-fit: cover;">
                            </td>
                            <td class="fw-semibold">{{ $p->judul }}</td>
                            <td class="text-muted small">{{ $p->kategori ?? '-' }}</td>
                            <td class="text-muted small">
                                {{ $p->batas_pendaftaran ? $p->batas_pendaftaran->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td>
                                @if ($p->is_dibuka)
                                    <span class="badge bg-success-subtle text-success-emphasis">Dibuka</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Ditutup</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ $p->link_pendaftaran }}" target="_blank" title="Buka Link"
                                   class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                                <a href="{{ route('admin.pendaftaran.edit', $p) }}"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                        data-bs-toggle="modal" data-bs-target="#modalHapus"
                                        data-id="{{ $p->id }}" data-nama="{{ $p->judul }}"
                                        data-url="{{ route('admin.pendaftaran.destroy', $p) }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada data pendaftaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pendaftaran->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $pendaftaran->links() }}
            </div>
        @endif
    </div>

    <div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Yakin ingin menghapus pendaftaran <strong id="namaHapus"></strong>?</p>
                    <p class="text-muted small mb-0 mt-2">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="formHapus" method="POST" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = document.getElementById('modalHapus');
        if (modal) {
            modal.addEventListener('show.bs.modal', function (event) {
                var btn = event.relatedTarget;
                document.getElementById('namaHapus').textContent = btn.getAttribute('data-nama');
                document.getElementById('formHapus').action = btn.getAttribute('data-url');
            });
        }
    });
</script>
@endpush