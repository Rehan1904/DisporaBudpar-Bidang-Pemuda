@php
    $isEdit = isset($dokumentasi);
    $gambarUrl = $isEdit ? $dokumentasi->gambar_url : null;
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="kegiatan_id" class="form-label fw-semibold">Terkait Kegiatan</label>
        <select name="kegiatan_id" id="kegiatan_id"
                class="form-select @error('kegiatan_id') is-invalid @enderror">
            <option value="">— Tidak terkait kegiatan (galeri umum) —</option>
            @foreach ($daftarKegiatan as $keg)
                <option value="{{ $keg->id }}"
                    {{ (string) old('kegiatan_id', $isEdit ? $dokumentasi->kegiatan_id : '') === (string) $keg->id ? 'selected' : '' }}>
                    {{ $keg->nama }}
                </option>
            @endforeach
        </select>
        @error('kegiatan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Kosongkan jika dokumentasi tidak terkait kegiatan tertentu.</div>
    </div>

    <div class="col-md-6">
        <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
        <input type="date" name="tanggal" id="tanggal"
               value="{{ old('tanggal', $isEdit && $dokumentasi->tanggal ? $dokumentasi->tanggal->format('Y-m-d') : '') }}"
               class="form-control @error('tanggal') is-invalid @enderror" required>
        @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Tahun galeri dihitung otomatis dari tanggal ini.</div>
    </div>

    <div class="col-12">
        <label for="nama" class="form-label fw-semibold">Nama / Keterangan Foto</label>
        <input type="text" name="nama" id="nama"
               value="{{ old('nama', $isEdit ? $dokumentasi->nama : '') }}"
               class="form-control @error('nama') is-invalid @enderror"
               placeholder="Contoh: Pelatihan Kewirausahaan — Sesi Pembukaan">
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="gambar" class="form-label fw-semibold">
            Foto <span class="text-danger">*</span>
        </label>
        <input type="file" name="gambar" id="gambar" accept="image/*"
               class="form-control @error('gambar') is-invalid @enderror" {{ $isEdit ? '' : 'required' }}>
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">
            Format: JPG, JPEG, PNG, WEBP. Maks 3 MB.
            @if ($isEdit) Kosongkan jika tidak ingin mengganti foto. @endif
        </div>
    </div>

    @if ($isEdit && $gambarUrl)
        <div class="col-12">
            <label class="form-label fw-semibold">Foto saat ini</label>
            <div>
                <img src="{{ $gambarUrl }}" alt="{{ $dokumentasi->nama }}"
                     class="rounded border"
                     style="max-height: 200px; object-fit: cover;">
            </div>
        </div>
    @endif
</div>