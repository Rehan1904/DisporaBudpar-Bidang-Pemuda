@extends('admin.layouts.app')

@section('title', 'Kegiatan')
@section('page-title', 'Kegiatan')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Daftar Kegiatan</h2>
            <p class="text-muted small mb-0">Kelola kegiatan, status pendaftaran online, daftar pendaftar, dan dokumentasi terkait.</p>
        </div>
        <a href="{{ route('admin.kegiatan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kegiatan
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.kegiatan.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <input type="text" name="q" value="{{ $search }}"
                           class="form-control" placeholder="Cari nama kegiatan...">
                </div>
                <div class="col-md-3">
                    <select name="status_pendaftaran" class="form-select">
                        <option value="">Semua Status Daftar</option>
                        <option value="dibuka" {{ $statusPendaftaran === 'dibuka' ? 'selected' : '' }}>Dibuka</option>
                        <option value="ditutup" {{ $statusPendaftaran === 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                        <option value="tidak_aktif" {{ $statusPendaftaran === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Filter
                    </button>
                    @if ($search !== '' || $statusPendaftaran !== '')
                        <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
                <div class="col-auto ms-auto text-muted small">
                    Total: <strong>{{ $kegiatan->total() }}</strong> kegiatan
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 80px;">Foto</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Pendaftaran</th>
                        <th class="text-center">Pendaftar</th>
                        <th class="text-center">Dokumentasi</th>
                        <th class="text-center">Peserta (Lama)</th>
                        <th style="width: 120px;" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kegiatan as $i => $k)
                        <tr>
                            <td class="text-muted">{{ $kegiatan->firstItem() + $i }}</td>
                            <td>
                                <img src="{{ $k->gambar_url }}" alt="{{ $k->nama }}"
                                     class="rounded border"
                                     style="width: 60px; height: 42px; object-fit: cover;">
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $k->nama }}</div>
                                <small class="text-muted">{{ $k->lokasi ?? '-' }}</small>
                            </td>
                            <td class="text-muted small">
                                {{ $k->tanggal ? $k->tanggal->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td class="small">
                                @if ($k->is_pendaftaran_dibuka)
                                    <span class="badge bg-success-subtle text-success-emphasis">Dibuka</span>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        s.d. {{ $k->batas_pendaftaran->translatedFormat('d M Y') }}
                                    </div>
                                @elseif ($k->buka_pendaftaran)
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Ditutup</span>
                                    @if ($k->batas_pendaftaran)
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            {{ $k->batas_pendaftaran->translatedFormat('d M Y') }}
                                        </div>
                                    @endif
                                @else
                                    <span class="badge bg-light text-muted border">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.pendaftaran.index', ['kegiatan_id' => $k->id]) }}"
                                   class="badge text-decoration-none {{ $k->pendaftar_count > 0 ? 'bg-primary-subtle text-primary-emphasis' : 'bg-light text-muted border' }}"
                                   title="Lihat pendaftar kegiatan ini">
                                    <i class="bi bi-people me-1"></i>{{ $k->pendaftar_count }}
                                </a>
                                @if ($k->pendaftar_count > 0)
                                    <div class="text-muted" style="font-size: 0.72rem;">
                                        Hadir: {{ $k->jumlah_hadir }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.dokumentasi.index', ['kegiatan_id' => $k->id]) }}"
                                   class="badge text-decoration-none {{ $k->dokumentasi_count > 0 ? 'bg-success-subtle text-success-emphasis' : 'bg-light text-muted border' }}"
                                   title="Lihat dokumentasi kegiatan ini">
                                    <i class="bi bi-images me-1"></i>{{ $k->dokumentasi_count }}
                                </a>
                            </td>
                            <td class="text-center text-muted small">{{ $k->peserta ?? '-' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.kegiatan.edit', $k) }}"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                        data-bs-toggle="modal" data-bs-target="#modalHapusKegiatan"
                                        data-id="{{ $k->id }}" data-nama="{{ $k->nama }}"
                                        data-pendaftar="{{ $k->pendaftar_count }}"
                                        data-url="{{ route('admin.kegiatan.destroy', $k) }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada data kegiatan{{ $search !== '' ? ' untuk pencarian "' . $search . '"' : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kegiatan->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $kegiatan->links() }}
            </div>
        @endif
    </div>

    <div class="modal fade" id="modalHapusKegiatan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Yakin ingin menghapus kegiatan <strong id="namaHapusKegiatan"></strong>?</p>
                    <p id="infoHapusKegiatan" class="text-muted small mb-0 mt-2">
                        Foto utama akan dihapus, namun dokumentasi terkait tetap tersimpan sebagai galeri umum.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="formHapusKegiatan" method="POST" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" id="btnKonfirmasiHapusKegiatan">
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
        var modal = document.getElementById('modalHapusKegiatan');
        if (modal) {
            modal.addEventListener('show.bs.modal', function (event) {
                var btn = event.relatedTarget;
                var jmlPendaftar = parseInt(btn.getAttribute('data-pendaftar') || '0', 10);
                document.getElementById('namaHapusKegiatan').textContent = btn.getAttribute('data-nama');
                document.getElementById('formHapusKegiatan').action = btn.getAttribute('data-url');
                var info = document.getElementById('infoHapusKegiatan');
                if (jmlPendaftar > 0) {
                    info.className = 'alert alert-warning small mb-0 mt-2 py-2';
                    info.textContent = 'Kegiatan ini sudah memiliki ' + jmlPendaftar + ' pendaftar sehingga penghapusan akan ditolak oleh sistem demi menjaga integritas data.';
                } else {
                    info.className = 'text-muted small mb-0 mt-2';
                    info.textContent = 'Foto utama akan dihapus, namun dokumentasi terkait tetap tersimpan sebagai galeri umum.';
                }
            });
        }
    });
</script>
@endpush