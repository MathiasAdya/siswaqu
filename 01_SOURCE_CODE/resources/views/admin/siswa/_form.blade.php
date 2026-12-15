<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="nis" class="form-label">NIS <span class="text-danger">*</span></label>
        <input type="text" id="nis" name="nis" inputmode="numeric" maxlength="20" required
               value="{{ old('nis', $siswa->nis) }}" placeholder="Contoh: 20260031"
               class="form-control @error('nis') is-invalid @enderror">
        @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @unless ($siswa->exists)<div class="form-text">NIS dipakai sebagai password awal akun siswa.</div>@endunless
    </div>
    <div class="col-12 col-md-6">
        <label for="nama" class="form-label">Nama lengkap <span class="text-danger">*</span></label>
        <input type="text" id="nama" name="nama" maxlength="100" required
               value="{{ old('nama', $siswa->nama) }}"
               class="form-control @error('nama') is-invalid @enderror">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="email" class="form-label">Email (untuk login) <span class="text-danger">*</span></label>
        <input type="email" id="email" name="email" maxlength="100" required
               value="{{ old('email', $siswa->user->email ?? '') }}" placeholder="nama@siswaqu.test"
               class="form-control @error('email') is-invalid @enderror">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
        <select id="kelas_id" name="kelas_id" required class="form-select @error('kelas_id') is-invalid @enderror">
            <option value="">– Pilih kelas –</option>
            @foreach ($daftarKelas as $k)
                <option value="{{ $k->id }}" @selected(old('kelas_id', $siswa->kelas_id) == $k->id)>{{ $k->nama_kelas }}</option>
            @endforeach
        </select>
        @error('kelas_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-6">
        <span class="form-label d-block">Jenis kelamin <span class="text-danger">*</span></span>
        @foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $kode => $label)
            <div class="form-check form-check-inline mt-1">
                <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror" type="radio" name="jenis_kelamin"
                       id="jk_{{ $kode }}" value="{{ $kode }}" @checked(old('jenis_kelamin', $siswa->jenis_kelamin) === $kode)>
                <label class="form-check-label" for="jk_{{ $kode }}">{{ $label }}</label>
            </div>
        @endforeach
        @error('jenis_kelamin')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="tanggal_lahir" class="form-label">Tanggal lahir</label>
        <input type="date" id="tanggal_lahir" name="tanggal_lahir" max="{{ now()->subDay()->toDateString() }}"
               value="{{ old('tanggal_lahir', $siswa->tanggal_lahir?->toDateString()) }}"
               class="form-control @error('tanggal_lahir') is-invalid @enderror">
        @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="alamat" class="form-label">Alamat</label>
        <textarea id="alamat" name="alamat" rows="2" maxlength="255"
                  class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $siswa->alamat) }}</textarea>
        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
