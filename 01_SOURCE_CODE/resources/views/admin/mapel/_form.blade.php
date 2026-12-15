<div class="row g-3">
    <div class="col-12 col-md-4">
        <label for="kode_mapel" class="form-label">Kode mapel <span class="text-danger">*</span></label>
        <input type="text" id="kode_mapel" name="kode_mapel" maxlength="20" required
               value="{{ old('kode_mapel', $mapel->kode_mapel) }}" placeholder="Contoh: KIM"
               class="form-control text-uppercase @error('kode_mapel') is-invalid @enderror">
        @error('kode_mapel')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Huruf, angka, atau tanda hubung. Disimpan dalam huruf besar.</div>
    </div>
    <div class="col-12 col-md-8">
        <label for="nama_mapel" class="form-label">Nama mata pelajaran <span class="text-danger">*</span></label>
        <input type="text" id="nama_mapel" name="nama_mapel" maxlength="100" required
               value="{{ old('nama_mapel', $mapel->nama_mapel) }}" placeholder="Contoh: Kimia"
               class="form-control @error('nama_mapel') is-invalid @enderror">
        @error('nama_mapel')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-4">
        <label for="kkm" class="form-label">KKM <span class="text-danger">*</span></label>
        <input type="number" id="kkm" name="kkm" min="0" max="100" required
               value="{{ old('kkm', $mapel->kkm) }}"
               class="form-control @error('kkm') is-invalid @enderror">
        @error('kkm')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Kriteria Ketuntasan Minimal, 0–100.</div>
    </div>
</div>
