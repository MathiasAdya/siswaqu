<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name" maxlength="100" required value="{{ old('name', $user->name) }}"
               class="form-control @error('name') is-invalid @enderror">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="email" class="form-label">Email (untuk login) <span class="text-danger">*</span></label>
        <input type="email" id="email" name="email" maxlength="100" required value="{{ old('email', $user->email) }}"
               placeholder="nama@siswaqu.test" class="form-control @error('email') is-invalid @enderror">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @unless ($user->exists)
        <div class="col-12 col-md-6">
            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
            <input type="password" id="password" name="password" minlength="8" required
                   class="form-control @error('password') is-invalid @enderror">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Minimal 8 karakter.</div>
        </div>
        <div class="col-12 col-md-6">
            <label for="password_confirmation" class="form-label">Ulangi password <span class="text-danger">*</span></label>
            <input type="password" id="password_confirmation" name="password_confirmation" required class="form-control">
        </div>
        <div class="col-12"><div class="form-text"><i class="bi bi-info-circle"></i> Akun yang dibuat di sini selalu ber-role <b>admin</b>. Akun guru dan siswa dibuat dari menu Guru/Siswa.</div></div>
    @endunless
</div>
