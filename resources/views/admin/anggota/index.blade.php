@extends('admin.layouts.app')

@section('title', 'Anggota')
@section('page-title', 'Anggota')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Daftar Anggota</h2>
            <p class="text-muted small mb-0">Kelola data anggota kelompok pemuda binaan.</p>
        </div>
        <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Anggota
        </a>
    </div>

    {{-- SEARCH --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.anggota.index') }}" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <input type="text" name="q" value="{{ $search }}"
                           class="form-control" placeholder="Cari nama anggota...">
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('admin.anggota.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
                <div class="col-auto ms-auto text-muted small">
                    Total: <strong>{{ $anggota->total() }}</strong> anggota
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th style="width: 80px;">Foto</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th style="width: 160px;" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($anggota as $i => $a)
                        <tr>
                            <td class="text-muted">{{ $anggota->firstItem() + $i }}</td>
                            <td>
                                <img src="{{ $a->foto_url }}" alt="{{ $a->nama }}"
                                     class="rounded-circle border"
                                     style="width: 42px; height: 42px; object-fit: cover;">
                            </td>
                            <td class="fw-semibold">{{ $a->nama }}</td>
                            <td class="text-muted">{{ $a->jabatan ?? '-' }}</td>
                            <td>
                                @if ($a->status === 'Aktif')
                                    <span class="badge bg-success-subtle text-success-emphasis">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $a->status }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.anggota.edit', $a->id) }}"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                        data-bs-toggle="modal" data-bs-target="#modalHapus"
                                        data-id="{{ $a->id }}" data-nama="{{ $a->nama }}"
                                        data-url="{{ route('admin.anggota.destroy', $a) }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada data anggota{{ $search !== '' ? ' untuk pencarian "' . $search . '"' : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($anggota->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $anggota->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL HAPUS --}}
    <div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Yakin ingin menghapus anggota <strong id="namaHapus"></strong>?</p>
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
        var modalHapus = document.getElementById('modalHapus');
        modalHapus.addEventListener('show.bs.modal', function (event) {
            var btn = event.relatedTarget;
            var nama = btn.getAttribute('data-nama');

            document.getElementById('namaHapus').textContent = nama;
            document.getElementById('formHapus').action = btn.getAttribute('data-url');
        });
    });
</script>
@endpush