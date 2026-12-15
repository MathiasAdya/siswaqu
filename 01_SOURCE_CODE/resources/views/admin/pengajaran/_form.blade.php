<div class="row g-3">
    <div class="col-12">
        <label for="guru_id" class="form-label">Guru pengampu <span class="text-danger">*</span></label>
        <select id="guru_id" name="guru_id" required class="form-select @error('guru_id') is-invalid @enderror">
            <option value="">– Pilih guru –</option>
            @foreach ($daftarGuru as $g)
                <option value="{{ $g->id }}" @selected(old('guru_id', $pengajaran->guru_id) == $g->id)>{{ $g->nama }} ({{ $g->nip }})</option>
            @endforeach
        </select>
        @error('guru_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
        <select id="kelas_id" name="kelas_id" required class="form-select @error('kelas_id') is-invalid @enderror">
            <option value="">– Pilih kelas –</option>
            @foreach ($daftarKelas as $k)
                <option value="{{ $k->id }}" @selected(old('kelas_id', $pengajaran->kelas_id) == $k->id)>{{ $k->nama_kelas }}</option>
            @endforeach
        </select>
        @error('kelas_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="mapel_id" class="form-label">Mata pelajaran <span class="text-danger">*</span></label>
        <select id="mapel_id" name="mapel_id" required class="form-select @error('mapel_id') is-invalid @enderror">
            <option value="">– Pilih mata pelajaran –</option>
            @foreach ($daftarMapel as $m)
                <option value="{{ $m->id }}" @selected(old('mapel_id', $pengajaran->mapel_id) == $m->id)>{{ $m->kode_mapel }} – {{ $m->nama_mapel }}</option>
            @endforeach
        </select>
        @error('mapel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="tahun_ajaran" class="form-label">Tahun ajaran <span class="text-danger">*</span></label>
        <input type="text" id="tahun_ajaran" name="tahun_ajaran" maxlength="9" required
               value="{{ old('tahun_ajaran', $pengajaran->tahun_ajaran) }}" placeholder="2026/2027"
               class="form-control @error('tahun_ajaran') is-invalid @enderror">
        @error('tahun_ajaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
        <select id="semester" name="semester" required class="form-select @error('semester') is-invalid @enderror">
            @foreach (['ganjil' => 'Ganjil', 'genap' => 'Genap'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected(old('semester', $pengajaran->semester) === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        @error('semester')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @if ($pengajaran->exists && $pengajaran->nilai()->exists())
        <div class="col-12">
            <div class="alert alert-warning mb-0 small"><i class="bi bi-exclamation-triangle"></i>
                Pengajaran ini sudah memiliki nilai, jadi kelasnya tidak bisa diganti. Guru, mapel, dan periode masih bisa diubah.</div>
        </div>
    @endif
</div>
