@php
    $isEdit = isset($pengguna);
    $lockRole = $isEdit && !empty($isLastAdmin);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name"
               value="{{ old('name', $isEdit ? $pengguna->name : '') }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" id="email"
               value="{{ old('email', $isEdit ? $pengguna->email : '') }}"
               class="form-control @error('email') is-invalid @enderror" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="role" class="form-label fw-semibold">Hak Akses <span class="text-danger">*</span></label>
        <select name="role" id="role"
                class="form-select @error('role') is-invalid @enderror" required>
            @foreach (\App\Models\User::ROLES as $val => $label)
                <option value="{{ $val }}"
                        {{ old('role', $isEdit ? $pengguna->role : \App\Models\User::ROLE_OPERATOR) === $val ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($lockRole)
            <div class="form-text text-warning">
                Ini adalah Administrator Utama terakhir sehingga hak aksesnya tidak dapat diturunkan.
            </div>
        @endif
    </div>

    <div class="col-md-6"></div>

    <div class="col-md-6">
        <label for="password" class="form-label fw-semibold">
            Password {!! $isEdit ? '<span class="text-muted fw-normal">(opsional)</span>' : '<span class="text-danger">*</span>' !!}
        </label>
        <input type="password" name="password" id="password"
               class="form-control @error('password') is-invalid @enderror" {{ $isEdit ? '' : 'required' }}>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Minimal 8 karakter. {{ $isEdit ? 'Kosongkan jika tidak ingin mengganti password.' : '' }}</div>
    </div>

    <div class="col-md-6">
        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation"
               class="form-control" {{ $isEdit ? '' : 'required' }}>
    </div>
</div>
