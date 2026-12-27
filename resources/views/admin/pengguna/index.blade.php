@extends('admin.layouts.app')

@section('title', 'Kelola Pengguna Internal')
@section('page-title', 'Kelola Pengguna')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Kelola Pengguna Internal</h2>
            <p class="text-muted small mb-0">
                Manajemen akun Administrator Utama dan Operator Bidang Pemuda (tidak ada registrasi publik).
            </p>
        </div>
        <a href="{{ route('admin.pengguna.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pengguna
        </a>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-3">
                    <div class="small text-muted">Administrator Utama</div>
                    <div class="h4 fw-bold text-primary mb-0">{{ $jumlahAdmin }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-3">
                    <div class="small text-muted">Operator Bidang Pemuda</div>
                    <div class="h4 fw-bold text-secondary mb-0">{{ $jumlahOperator }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Hak Akses</th>
                        <th style="width: 140px;" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $i => $u)
                        @php
                            $isSelf = $u->id === auth()->id();
                            $isLastAdmin = $u->isAdmin() && $jumlahAdmin <= 1;
                        @endphp
                        <tr>
                            <td class="text-muted">{{ $i + 1 }}</td>
                            <td class="fw-semibold">
                                {{ $u->name }}
                                @if ($isSelf)
                                    <span class="badge bg-light text-muted border ms-1">Anda</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $u->email }}</td>
                            <td>
                                @if ($u->isAdmin())
                                    <span class="badge bg-primary-subtle text-primary-emphasis">{{ $u->role_label }}</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $u->role_label }}</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.pengguna.edit', $u) }}"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if (!$isSelf && !$isLastAdmin)
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                            data-bs-toggle="modal" data-bs-target="#modalHapusUser"
                                            data-nama="{{ $u->name }}"
                                            data-url="{{ route('admin.pengguna.destroy', $u) }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @else
                                    <button type="button" class="btn btn-sm btn-outline-secondary" disabled
                                            title="{{ $isSelf ? 'Akun sedang digunakan' : 'Administrator Utama terakhir' }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalHapusUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Yakin ingin menghapus akun <strong id="namaHapusUser"></strong>?</p>
                    <p class="text-muted small mb-0 mt-2">Pengguna tersebut tidak akan dapat masuk ke panel admin lagi.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="formHapusUser" method="POST" class="m-0">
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
        var modal = document.getElementById('modalHapusUser');
        if (modal) {
            modal.addEventListener('show.bs.modal', function (event) {
                var btn = event.relatedTarget;
                document.getElementById('namaHapusUser').textContent = btn.getAttribute('data-nama');
                document.getElementById('formHapusUser').action = btn.getAttribute('data-url');
            });
        }
    });
</script>
@endpush
