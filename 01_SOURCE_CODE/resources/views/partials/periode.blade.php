{{-- Pemilih periode (tahun ajaran + semester). Params: $daftarPeriode, $periode, opsional $extra (hidden inputs). --}}
<form method="GET" class="d-flex gap-2 align-items-center no-print">
    @foreach ($extra ?? [] as $name => $value)
        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
    @endforeach
    <label for="periode" class="small text-secondary text-nowrap">Periode</label>
    <select id="periode" name="periode" class="form-select form-select-sm" onchange="this.form.submit()" @disabled($daftarPeriode->isEmpty())>
        @forelse ($daftarPeriode as $p)
            <option value="{{ $p->key() }}" @selected($periode && $p->key() === $periode->key())>{{ $p->label() }}</option>
        @empty
            <option>Belum ada data</option>
        @endforelse
    </select>
    <noscript><button class="btn btn-sm btn-primary">Tampilkan</button></noscript>
</form>
