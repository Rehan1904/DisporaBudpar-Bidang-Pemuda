@php
    $isEdit = isset($pendaftaran);
    $fotoUrl = $isEdit ? $pendaftaran->foto_url : null;
@endphp

<div class="row g-3">
    <div class="col-md-8">
        <label for="judul" class="form-label fw-semibold">Judul Lomba/Pendaftaran <span class="text-danger">*</span></label>
        <input type="text" name="judul" id="judul"
               value="{{ old('judul', $isEdit ? $pendaftaran->judul : '') }}"
               class="form-control @error('judul') is-invalid @enderror"
               placeholder="Contoh: Lomba Karya Tulis Ilmiah 2026" required>
        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="kategori" class="form-label fw-semibold">Kategori</label>
        <input type="text" name="kategori" id="kategori"
               value="{{ old('kategori', $isEdit ? $pendaftaran->kategori : '') }}"
               class="form-control @error('kategori') is-invalid @enderror"
               placeholder="Contoh: Olahraga, Seni, Akademik">
        @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="link_pendaftaran" class="form-label fw-semibold">Link Pendaftaran (Google Form, dll) <span class="text-danger">*</span></label>
        <input type="url" name="link_pendaftaran" id="link_pendaftaran"
               value="{{ old('link_pendaftaran', $isEdit ? $pendaftaran->link_pendaftaran : '') }}"
               class="form-control @error('link_pendaftaran') is-invalid @enderror"
               placeholder="https://forms.gle/..." required>
        @error('link_pendaftaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Wajib diawali http:// atau https://</div>
    </div>

    <div class="col-md-3">
        <label for="batas_pendaftaran" class="form-label fw-semibold">Batas Pendaftaran <span class="text-danger">*</span></label>
        <input type="date" name="batas_pendaftaran" id="batas_pendaftaran"
               value="{{ old('batas_pendaftaran', $isEdit && $pendaftaran->batas_pendaftaran ? $pendaftaran->batas_pendaftaran->format('Y-m-d') : '') }}"
               class="form-control @error('batas_pendaftaran') is-invalid @enderror" required>
        @error('batas_pendaftaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label for="tanggal_lomba" class="form-label fw-semibold">Tanggal Lomba</label>
        <input type="date" name="tanggal_lomba" id="tanggal_lomba"
               value="{{ old('tanggal_lomba', $isEdit && $pendaftaran->tanggal_lomba ? $pendaftaran->tanggal_lomba->format('Y-m-d') : '') }}"
               class="form-control @error('tanggal_lomba') is-invalid @enderror">
        @error('tanggal_lomba') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="penyelenggara" class="form-label fw-semibold">Penyelenggara</label>
        <input type="text" name="penyelenggara" id="penyelenggara"
               value="{{ old('penyelenggara', $isEdit ? $pendaftaran->penyelenggara : '') }}"
               class="form-control @error('penyelenggara') is-invalid @enderror"
               placeholder="Contoh: Bidang Pemuda Disporabudpar">
        @error('penyelenggara') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="lokasi" class="form-label fw-semibold">Lokasi</label>
        <input type="text" name="lokasi" id="lokasi"
               value="{{ old('lokasi', $isEdit ? $pendaftaran->lokasi : '') }}"
               class="form-control @error('lokasi') is-invalid @enderror"
               placeholder="Contoh: GOR Kota Banjarbaru / Online">
        @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
        <textarea name="deskripsi" id="deskripsi" rows="4"
                  class="form-control @error('deskripsi') is-invalid @enderror"
                  placeholder="Penjelasan lengkap mengenai lomba..." required>{{ old('deskripsi', $isEdit ? $pendaftaran->deskripsi : '') }}</textarea>
        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="foto" class="form-label fw-semibold">Foto / Poster Lomba</label>
        <input type="file" name="foto" id="foto" accept="image/*"
               class="form-control @error('foto') is-invalid @enderror">
        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">
            Format: JPG, JPEG, PNG, WEBP. Maks 3 MB.
            @if ($isEdit) Kosongkan jika tidak ingin mengganti foto. @endif
        </div>
    </div>

    @if ($isEdit && $fotoUrl)
        <div class="col-12 mt-4">
            <label class="form-label fw-semibold">Foto saat ini</label>
            <div>
                <img src="{{ $fotoUrl }}" alt="{{ $pendaftaran->judul }}"
                     class="rounded border"
                     style="max-height: 200px; object-fit: cover;">
            </div>
        </div>
    @endif
</div>