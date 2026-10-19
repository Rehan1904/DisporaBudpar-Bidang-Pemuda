@php
    $isEdit = isset($anggota);
    $fotoUrl = $isEdit ? $anggota->foto_url : null;
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="nama" class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
        <input type="text" name="nama" id="nama"
               value="{{ old('nama', $isEdit ? $anggota->nama : '') }}"
               class="form-control @error('nama') is-invalid @enderror"
               placeholder="Nama lengkap anggota" required>
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="jabatan" class="form-label fw-semibold">Jabatan</label>
        <input type="text" name="jabatan" id="jabatan"
               value="{{ old('jabatan', $isEdit ? $anggota->jabatan : '') }}"
               class="form-control @error('jabatan') is-invalid @enderror"
               placeholder="Contoh: Ketua, Anggota, Sekretaris">
        @error('jabatan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
        <select name="status" id="status"
                class="form-select @error('status') is-invalid @enderror" required>
            <option value="Aktif" {{ old('status', $isEdit ? $anggota->status : 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Tidak Aktif" {{ old('status', $isEdit ? $anggota->status : '') === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="foto" class="form-label fw-semibold">Foto</label>
        <input type="file" name="foto" id="foto" accept="image/*"
               class="form-control @error('foto') is-invalid @enderror">
        @error('foto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">
            Format: JPG, JPEG, PNG, WEBP. Maks 3 MB.
            @if ($isEdit)
                Kosongkan jika tidak ingin mengganti foto.
            @endif
        </div>
    </div>

    @if ($isEdit && $fotoUrl)
        <div class="col-12">
            <label class="form-label fw-semibold">Foto saat ini</label>
            <div>
                <img src="{{ $fotoUrl }}" alt="{{ $anggota->nama }}"
                     class="rounded-circle border"
                     style="width: 100px; height: 100px; object-fit: cover;">
            </div>
        </div>
    @endif
</div>