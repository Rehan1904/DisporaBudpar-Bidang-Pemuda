@extends('admin.layouts.app')

@section('title', 'Detail Pendaftar')
@section('page-title', 'Detail Pendaftar')

@section('content')

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.pendaftaran.index') }}">Data Pendaftar</a></li>
            <li class="breadcrumb-item active">{{ $pendaftar->kode_registrasi }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h5 fw-bold mb-0">{{ $pendaftar->nama }}</h2>
                        <small class="text-muted">Kode Registrasi: {{ $pendaftar->kode_registrasi }}</small>
                    </div>
                    @php
                        $badgeClass = match ($pendaftar->status_kehadiran) {
                            'Hadir'       => 'bg-success-subtle text-success-emphasis',
                            'Tidak Hadir' => 'bg-danger-subtle text-danger-emphasis',
                            default       => 'bg-secondary-subtle text-secondary-emphasis',
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ $pendaftar->status_kehadiran }}</span>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr>
                                <th class="text-muted small" style="width: 210px;">Nama Lengkap</th>
                                <td class="fw-semibold">{{ $pendaftar->nama }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted small">Email</th>
                                <td>{{ $pendaftar->email }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted small">Nomor HP / WhatsApp</th>
                                <td>{{ $pendaftar->no_hp }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted small">Kategori Pendaftaran</th>
                                <td>
                                    @if ($pendaftar->nama_tim)
                                        Beregu — <span class="badge bg-info-subtle text-info-emphasis">{{ $pendaftar->nama_tim }}</span>
                                    @else
                                        Individu
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="text-muted small">Asal Instansi / Komunitas</th>
                                <td>{{ $pendaftar->asal_instansi ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted small">Catatan</th>
                                <td>{{ $pendaftar->catatan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted small">Waktu Pendaftaran</th>
                                <td>{{ $pendaftar->created_at?->translatedFormat('d F Y, H:i') }} WITA</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-bold small">Pencatatan Kehadiran</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.pendaftaran.kehadiran', $pendaftar) }}">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label for="status_kehadiran" class="form-label small fw-semibold">Status Kehadiran</label>
                            <select name="status_kehadiran" id="status_kehadiran"
                                    class="form-select @error('status_kehadiran') is-invalid @enderror" required>
                                @foreach (\App\Models\PendaftarKegiatan::STATUS_KEHADIRAN_LIST as $st)
                                    <option value="{{ $st }}" {{ $pendaftar->status_kehadiran === $st ? 'selected' : '' }}>
                                        {{ $st }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status_kehadiran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-lg me-1"></i> Simpan Kehadiran
                        </button>
                    </form>
                </div>
            </div>

            @if ($pendaftar->kegiatan)
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white fw-bold small">Kegiatan Terkait</div>
                    <div class="card-body small">
                        <div class="fw-semibold mb-1">{{ $pendaftar->kegiatan->nama }}</div>
                        <div class="text-muted mb-3">
                            <i class="bi bi-calendar-event me-1"></i>
                            {{ $pendaftar->kegiatan->tanggal->translatedFormat('d F Y') }}
                        </div>
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.pendaftaran.index', ['kegiatan_id' => $pendaftar->kegiatan->id]) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-people me-1"></i> Semua Pendaftar Kegiatan Ini
                            </a>
                            <a href="{{ route('admin.dokumentasi.index', ['kegiatan_id' => $pendaftar->kegiatan->id]) }}"
                               class="btn btn-sm btn-outline-success">
                                <i class="bi bi-images me-1"></i> Dokumentasi ({{ $pendaftar->kegiatan->dokumentasi_count }})
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-outline-secondary w-100">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pendaftar
            </a>
        </div>
    </div>

@endsection
