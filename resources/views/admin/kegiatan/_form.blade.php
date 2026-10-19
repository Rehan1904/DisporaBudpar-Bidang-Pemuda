@php
    $isEdit = isset($kegiatan);
    $gambarUrl = $isEdit ? $kegiatan->gambar_url : null;
@endphp

<div class="row g-3">
    <div class="col-md-8">
        <label for="nama" class="form-label fw-semibold">Nama Kegiatan <span class="text-danger">*</span></label>
        <input type="text" name="nama" id="nama"
               value="{{ old('nama', $isEdit ? $kegiatan->nama : '') }}"
               class="form-control @error('nama') is-invalid @enderror"
               placeholder="Contoh: Pelatihan Kewirausahaan Pemuda" required>
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
        <input type="date" name="tanggal" id="tanggal"
               value="{{ old('tanggal', $isEdit && $kegiatan->tanggal ? $kegiatan->tanggal->format('Y-m-d') : '') }}"
               class="form-control @error('tanggal') is-invalid @enderror" required>
        @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="lokasi" class="form-label fw-semibold">Lokasi</label>
        <input type="text" name="lokasi" id="lokasi"
               value="{{ old('lokasi', $isEdit ? $kegiatan->lokasi : '') }}"
               class="form-control @error('lokasi') is-invalid @enderror"
               placeholder="Contoh: Aula Disporabudpar">
        @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="penyelenggara" class="form-label fw-semibold">Penyelenggara</label>
        <input type="text" name="penyelenggara" id="penyelenggara"
               value="{{ old('penyelenggara', $isEdit ? $kegiatan->penyelenggara : '') }}"
               class="form-control @error('penyelenggara') is-invalid @enderror"
               placeholder="Contoh: Bidang Pemuda Disporabudpar">
        @error('penyelenggara') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="peserta" class="form-label fw-semibold">Jumlah Peserta</label>
        <input type="number" name="peserta" id="peserta" min="0"
               value="{{ old('peserta', $isEdit ? $kegiatan->peserta : '') }}"
               class="form-control @error('peserta') is-invalid @enderror"
               placeholder="Contoh: 30">
        @error('peserta') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-8">
        <label for="gambar" class="form-label fw-semibold">Foto Utama</label>
        <input type="file" name="gambar" id="gambar" accept="image/*"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">
            Format: JPG, JPEG, PNG, WEBP. Maks 3 MB.
            @if ($isEdit) Kosongkan jika tidak ingin mengganti gambar. @endif
        </div>
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label fw-semibold">Deskripsi Singkat</label>
        <textarea name="deskripsi" id="deskripsi" rows="2"
                  class="form-control @error('deskripsi') is-invalid @enderror"
                  placeholder="Ringkasan singkat kegiatan (tampil di kartu)">{{ old('deskripsi', $isEdit ? $kegiatan->deskripsi : '') }}</textarea>
        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi_lengkap" class="form-label fw-semibold">Deskripsi Lengkap</label>
        <textarea name="deskripsi_lengkap" id="deskripsi_lengkap" rows="5"
                  class="form-control @error('deskripsi_lengkap') is-invalid @enderror"
                  placeholder="Penjelasan detail kegiatan (tampil di halaman detail)">{{ old('deskripsi_lengkap', $isEdit ? $kegiatan->deskripsi_lengkap : '') }}</textarea>
        @error('deskripsi_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    @if ($isEdit && $gambarUrl)
        <div class="col-12">
            <label class="form-label fw-semibold">Foto saat ini</label>
            <div>
                <img src="{{ $gambarUrl }}" alt="{{ $kegiatan->nama }}"
                     class="rounded border"
                     style="max-height: 200px; object-fit: cover;">
            </div>
        </div>
    @endif
</div>