@extends('admin.layouts.app')

@section('title', 'Data Pendaftar')
@section('page-title', 'Data Pendaftar')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Daftar Pendaftar Kegiatan</h2>
            <p class="text-muted small mb-0">
                Kelola data pendaftar yang masuk melalui formulir internal website dan pencatatan kehadiran peserta.
                @if ($kegiatanTerpilih)
                    <br><strong>Kegiatan terpilih:</strong> {{ $kegiatanTerpilih->nama }}
                @endif
            </p>
        </div>
        <div class="d-flex gap-2">
            @if ($kegiatanTerpilih)
                <a href="{{ route('admin.dokumentasi.index', ['kegiatan_id' => $kegiatanTerpilih->id]) }}"
                   class="btn btn-outline-success btn-sm">
                    <i class="bi bi-images me-1"></i> Dokumentasi Kegiatan
                </a>
            @endif
            <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-calendar-event me-1"></i> Kelola Kegiatan
            </a>
        </div>
    </div>

    {{-- RINGKASAN SESUAI FILTER --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="small text-muted">Jumlah Pendaftar</div>
                    <div class="h4 fw-bold text-primary mb-0">{{ $ringkasan['total'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="small text-muted">Jumlah Hadir</div>
                    <div class="h4 fw-bold text-success mb-0">{{ $ringkasan['hadir'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="small text-muted">Tidak Hadir</div>
                    <div class="h4 fw-bold text-danger mb-0">{{ $ringkasan['tidak_hadir'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="small text-muted">Belum Dicatat</div>
                    <div class="h4 fw-bold text-secondary mb-0">{{ $ringkasan['belum_dicatat'] }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.pendaftaran.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="q" class="form-label small fw-semibold mb-1">Cari Pendaftar</label>
                    <input type="text" name="q" id="q" value="{{ $search }}"
                           class="form-control" placeholder="Nama, email, HP, tim, instansi...">
                </div>
                <div class="col-md-4">
                    <label for="kegiatan_id" class="form-label small fw-semibold mb-1">Kegiatan</label>
                    <select name="kegiatan_id" id="kegiatan_id" class="form-select">
                        <option value="">Semua Kegiatan</option>
                        @foreach ($daftarKegiatan as $keg)
                            <option value="{{ $keg->id }}" {{ $kegiatanId === (string) $keg->id ? 'selected' : '' }}>
                                {{ $keg->nama }} ({{ $keg->pendaftar_count }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status_kehadiran" class="form-label small fw-semibold mb-1">Kehadiran</label>
                    <select name="status_kehadiran" id="status_kehadiran" class="form-select">
                        <option value="">Semua</option>
                        @foreach (\App\Models\PendaftarKegiatan::STATUS_KEHADIRAN_LIST as $st)
                            <option value="{{ $st }}" {{ $statusKehadiran === $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    @if ($search !== '' || $kegiatanId !== '' || $statusKehadiran !== '')
                        <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL PENDAFTAR --}}
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Kode &amp; Nama</th>
                        <th>Kegiatan</th>
                        <th>Kontak</th>
                        <th>Tim</th>
                        <th>Waktu Daftar</th>
                        <th style="width: 170px;">Status Kehadiran</th>
                        <th style="width: 100px;" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftar as $i => $p)
                        <tr>
                            <td class="text-muted">{{ $pendaftar->firstItem() + $i }}</td>
                            <td>
                                <div class="fw-semibold">{{ $p->nama }}</div>
                                <small class="text-muted">{{ $p->kode_registrasi }}</small>
                                @if ($p->asal_instansi)
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $p->asal_instansi }}</div>
                                @endif
                            </td>
                            <td class="small">
                                {{ $p->kegiatan?->nama ?? '-' }}
                            </td>
                            <td class="small text-muted">
                                <div><i class="bi bi-telephone me-1"></i>{{ $p->no_hp }}</div>
                                <div><i class="bi bi-envelope me-1"></i>{{ $p->email }}</div>
                            </td>
                            <td class="small">
                                @if ($p->nama_tim)
                                    <span class="badge bg-info-subtle text-info-emphasis">{{ $p->nama_tim }}</span>
                                @else
                                    <span class="text-muted">Individu</span>
                                @endif
                            </td>
                            <td class="small text-muted text-nowrap">
                                {{ $p->created_at?->translatedFormat('d M Y') }}<br>
                                <span style="font-size: 0.75rem;">{{ $p->created_at?->format('H:i') }} WITA</span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.pendaftaran.kehadiran', $p) }}" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status_kehadiran" class="form-select form-select-sm"
                                            aria-label="Status kehadiran {{ $p->nama }}"
                                            onchange="this.form.submit()">
                                        @foreach (\App\Models\PendaftarKegiatan::STATUS_KEHADIRAN_LIST as $st)
                                            <option value="{{ $st }}" {{ $p->status_kehadiran === $st ? 'selected' : '' }}>
                                                {{ $st }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.pendaftaran.show', $p) }}"
                                   class="btn btn-sm btn-outline-primary" title="Detail Identitas">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                        data-bs-toggle="modal" data-bs-target="#modalHapusPendaftar"
                                        data-nama="{{ $p->nama }}"
                                        data-url="{{ route('admin.pendaftaran.destroy', $p) }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada data pendaftar{{ ($search !== '' || $kegiatanId !== '' || $statusKehadiran !== '') ? ' yang cocok dengan filter' : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pendaftar->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $pendaftar->links() }}
            </div>
        @endif
    </div>

    <div class="modal fade" id="modalHapusPendaftar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Yakin ingin menghapus data pendaftar <strong id="namaHapusPendaftar"></strong>?</p>
                    <p class="text-muted small mb-0 mt-2">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="formHapusPendaftar" method="POST" class="m-0">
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
        var modal = document.getElementById('modalHapusPendaftar');
        if (modal) {
            modal.addEventListener('show.bs.modal', function (event) {
                var btn = event.relatedTarget;
                document.getElementById('namaHapusPendaftar').textContent = btn.getAttribute('data-nama');
                document.getElementById('formHapusPendaftar').action = btn.getAttribute('data-url');
            });
        }
    });
</script>
@endpush
