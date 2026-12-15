@extends('layouts.app')
@section('title', 'Input Nilai')
@section('content')
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="{{ route('guru.nilai.index') }}">Input nilai</a></li>
    <li class="breadcrumb-item active">{{ $pengajaran->label }}</li>
</ol></nav>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">{{ $pengajaran->mapel->nama_mapel }} · {{ $pengajaran->kelas->nama_kelas }}</h1>
        <div class="text-secondary small">{{ $pengajaran->periode }} · KKM {{ $pengajaran->mapel->kkm }} ·
            Nilai akhir = 30% tugas + 30% UTS + 40% UAS</div>
    </div>
    <a href="{{ route('guru.laporan.index', ['pengajaran' => $pengajaran->id]) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
</div>

@if ($siswa->isEmpty())
    <div class="alert alert-info">Kelas ini belum memiliki siswa.</div>
@else
<form method="POST" action="{{ route('guru.nilai.update', $pengajaran) }}" id="form-nilai" novalidate>
    @csrf @method('PUT')
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0 table-nilai">
                <thead class="table-light">
                    <tr><th>#</th><th>NIS</th><th>Nama siswa</th><th>Tugas</th><th>UTS</th><th>UAS</th><th class="text-end">Nilai akhir</th><th>Status</th></tr>
                </thead>
                <tbody>
                @foreach ($siswa as $i => $s)
                    @php($n = $s->nilai->first())
                    <tr data-kkm="{{ $pengajaran->mapel->kkm }}">
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $s->nis }}</td>
                        <td class="text-nowrap">{{ $s->nama }}</td>
                        @foreach (['tugas' => $n?->nilai_tugas, 'uts' => $n?->nilai_uts, 'uas' => $n?->nilai_uas] as $field => $value)
                            @php($key = "nilai.$s->id.$field")
                            <td>
                                <input type="number" name="nilai[{{ $s->id }}][{{ $field }}]" value="{{ old($key, $value) }}"
                                       min="0" max="100" step="0.01" inputmode="decimal" aria-label="Nilai {{ $field }} {{ $s->nama }}"
                                       class="form-control form-control-sm komponen @error($key) is-invalid @enderror">
                                @error($key)<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </td>
                        @endforeach
                        <td class="text-end fw-semibold akhir">{{ $n ? number_format($n->nilai_akhir, 2) : '–' }}</td>
                        <td class="status">@include('partials.status', ['nilai' => $n?->nilai_akhir, 'kkm' => $pengajaran->mapel->kkm])</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="small text-secondary">Kosongkan ketiga kolom pada satu baris untuk menghapus nilai siswa tersebut.</span>
            <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan semua nilai</button>
        </div>
    </div>
</form>
@endif
@endsection

@push('scripts')
<script>
    // Pratinjau nilai akhir & status di browser. Perhitungan resmi tetap di server (model Nilai).
    document.querySelectorAll('#form-nilai tbody tr').forEach(function (row) {
        const inputs = row.querySelectorAll('input.komponen');
        const kkm = parseFloat(row.dataset.kkm);
        const update = function () {
            const v = Array.from(inputs).map(i => i.value === '' ? null : parseFloat(i.value));
            const akhir = row.querySelector('.akhir'), status = row.querySelector('.status');
            if (v.some(x => x === null || isNaN(x) || x < 0 || x > 100)) {
                akhir.textContent = '–';
                status.innerHTML = '<span class="badge text-bg-secondary">' + (v.every(x => x === null) ? 'Belum dinilai' : 'Belum lengkap') + '</span>';
                return;
            }
            const n = Math.round((0.3 * v[0] + 0.3 * v[1] + 0.4 * v[2]) * 100) / 100;
            akhir.textContent = n.toFixed(2);
            status.innerHTML = n >= kkm ? '<span class="badge text-bg-success">Tuntas</span>' : '<span class="badge text-bg-danger">Belum tuntas</span>';
        };
        inputs.forEach(i => i.addEventListener('input', update));
    });
</script>
@endpush
