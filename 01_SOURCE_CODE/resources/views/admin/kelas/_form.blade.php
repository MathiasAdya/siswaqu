<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="nama_kelas" class="form-label">Nama kelas <span class="text-danger">*</span></label>
        <input type="text" id="nama_kelas" name="nama_kelas" maxlength="50" required
               value="{{ old('nama_kelas', $kelas->nama_kelas) }}" placeholder="Contoh: X IPA 2"
               class="form-control @error('nama_kelas') is-invalid @enderror">
        @error('nama_kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="tingkat" class="form-label">Tingkat <span class="text-danger">*</span></label>
        <select id="tingkat" name="tingkat" required class="form-select @error('tingkat') is-invalid @enderror">
            <option value="">– Pilih tingkat –</option>
            @foreach ([10, 11, 12] as $t)
                <option value="{{ $t }}" @selected(old('tingkat', $kelas->tingkat) == $t)>{{ $t }}</option>
            @endforeach
        </select>
        @error('tingkat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="wali_kelas_id" class="form-label">Wali kelas</label>
        <select id="wali_kelas_id" name="wali_kelas_id" class="form-select @error('wali_kelas_id') is-invalid @enderror">
            <option value="">– Belum ditentukan –</option>
            @foreach ($daftarGuru as $g)
                <option value="{{ $g->id }}" @selected(old('wali_kelas_id', $kelas->wali_kelas_id) == $g->id)>{{ $g->nama }} ({{ $g->nip }})</option>
            @endforeach
        </select>
        @error('wali_kelas_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Satu guru hanya bisa menjadi wali di satu kelas.</div>
    </div>
</div>
