<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="nip" class="form-label">NIP <span class="text-danger">*</span></label>
        <input type="text" id="nip" name="nip" inputmode="numeric" maxlength="18" required
               value="{{ old('nip', $guru->nip) }}" placeholder="8–18 digit angka"
               class="form-control @error('nip') is-invalid @enderror">
        @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @unless ($guru->exists)<div class="form-text">NIP dipakai sebagai password awal akun guru.</div>@endunless
    </div>
    <div class="col-12 col-md-6">
        <label for="nama" class="form-label">Nama lengkap <span class="text-danger">*</span></label>
        <input type="text" id="nama" name="nama" maxlength="100" required
               value="{{ old('nama', $guru->nama) }}"
               class="form-control @error('nama') is-invalid @enderror">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="email" class="form-label">Email (untuk login) <span class="text-danger">*</span></label>
        <input type="email" id="email" name="email" maxlength="100" required
               value="{{ old('email', $guru->user->email ?? '') }}" placeholder="nama@siswaqu.test"
               class="form-control @error('email') is-invalid @enderror">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-6">
        <span class="form-label d-block">Jenis kelamin <span class="text-danger">*</span></span>
        @foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $kode => $label)
            <div class="form-check form-check-inline mt-1">
                <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror" type="radio" name="jenis_kelamin"
                       id="jk_{{ $kode }}" value="{{ $kode }}" @checked(old('jenis_kelamin', $guru->jenis_kelamin) === $kode)>
                <label class="form-check-label" for="jk_{{ $kode }}">{{ $label }}</label>
            </div>
        @endforeach
        @error('jenis_kelamin')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="no_hp" class="form-label">No. HP</label>
        <input type="tel" id="no_hp" name="no_hp" maxlength="16"
               value="{{ old('no_hp', $guru->no_hp) }}" placeholder="08xxxxxxxxxx"
               class="form-control @error('no_hp') is-invalid @enderror">
        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="alamat" class="form-label">Alamat</label>
        <textarea id="alamat" name="alamat" rows="2" maxlength="255"
                  class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $guru->alamat) }}</textarea>
        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
