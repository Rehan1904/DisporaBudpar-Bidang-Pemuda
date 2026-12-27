@extends('admin.layouts.app')

@section('title', 'Dokumentasi')
@section('page-title', 'Dokumentasi')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Daftar Dokumentasi</h2>
            <p class="text-muted small mb-0">Kelola galeri foto kegiatan.</p>
        </div>
        <a href="{{ route('admin.dokumentasi.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Dokumentasi
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.dokumentasi.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" name="q" value="{{ $search }}"
                           class="form-control" placeholder="Cari nama dokumentasi...">
                </div>
                <div class="col-md-3">
                    <select name="kegiatan_id" class="form-select">
                        <option value="">Semua Kegiatan</option>
                        <option value="umum" {{ $kegiatanId === 'umum' ? 'selected' : '' }}>Galeri Umum (Tanpa Kegiatan)</option>
                        @foreach ($daftarKegiatan as $keg)
                            <option value="{{ $keg->id }}" {{ $kegiatanId === (string) $keg->id ? 'selected' : '' }}>
                                {{ $keg->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="tahun" class="form-select">
                        <option value="">Semua Tahun</option>
                        @foreach ($daftarTahun as $th)
                            <option value="{{ $th }}" {{ (string) $tahun === (string) $th ? 'selected' : '' }}>
                                {{ $th }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Filter
                    </button>
                    @if ($search !== '' || ($tahun !== null && $tahun !== '') || $kegiatanId !== '')
                        <a href="{{ route('admin.dokumentasi.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
                <div class="col-auto ms-auto text-muted small">
                    Total: <strong>{{ $dokumentasi->total() }}</strong> foto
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
                        <th style="width: 100px;">Foto</th>
                        <th>Nama / Keterangan</th>
                        <th>Kegiatan Terkait</th>
                        <th>Tanggal</th>
                        <th>Tahun</th>
                        <th style="width: 160px;" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dokumentasi as $i => $dok)
                        <tr>
                            <td class="text-muted">{{ $dokumentasi->firstItem() + $i }}</td>
                            <td>
                                <img src="{{ $dok->gambar_url }}" alt="{{ $dok->nama }}"
                                     class="rounded border"
                                     style="width: 70px; height: 50px; object-fit: cover;">
                            </td>
                            <td class="fw-semibold">{{ $dok->nama ?? '-' }}</td>
                            <td class="text-muted small">
                                @if ($dok->kegiatan)
                                    <span class="badge bg-primary-subtle text-primary-emphasis">
                                        {{ $dok->kegiatan->nama }}
                                    </span>
                                @else
                                    <span class="text-muted fst-italic">Galeri umum</span>
                                @endif
                            </td>
                            <td class="text-muted small">
                                {{ $dok->tanggal ? $dok->tanggal->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td class="text-muted small">{{ $dok->tahun ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.dokumentasi.edit', $dok) }}"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                        data-bs-toggle="modal" data-bs-target="#modalHapusDok"
                                        data-id="{{ $dok->id }}" data-nama="{{ $dok->nama ?? 'foto ini' }}"
                                        data-url="{{ route('admin.dokumentasi.destroy', $dok) }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada data dokumentasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($dokumentasi->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $dokumentasi->links() }}
            </div>
        @endif
    </div>

    <div class="modal fade" id="modalHapusDok" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Yakin ingin menghapus <strong id="namaHapusDok"></strong>?</p>
                    <p class="text-muted small mb-0 mt-2">Foto akan dihapus permanen dari penyimpanan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="formHapusDok" method="POST" class="m-0">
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
        var modal = document.getElementById('modalHapusDok');
        if (modal) {
            modal.addEventListener('show.bs.modal', function (event) {
                var btn = event.relatedTarget;
                document.getElementById('namaHapusDok').textContent = btn.getAttribute('data-nama');
                document.getElementById('formHapusDok').action = btn.getAttribute('data-url');
            });
        }
    });
</script>
@endpush