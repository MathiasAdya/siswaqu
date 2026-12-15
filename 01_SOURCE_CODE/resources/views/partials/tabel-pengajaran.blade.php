{{-- Tabel nilai satu pengajaran. Params: $pengajaran, $siswa (relasi nilai sudah difilter), $aksi (URL PDF) --}}
@php
    $kkm = $pengajaran->mapel->kkm;
    $terisi = $siswa->map(fn ($s) => $s->nilai->first())->filter();
@endphp
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <strong>{{ $pengajaran->label }}</strong>
            <span class="text-secondary small">· {{ $pengajaran->periode }} · KKM {{ $kkm }}</span>
        </div>
        <a href="{{ $aksi }}" class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i> Cetak PDF</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead><tr><th>#</th><th>NIS</th><th>Nama</th><th class="text-end">Tugas</th><th class="text-end">UTS</th><th class="text-end">UAS</th><th class="text-end">Akhir</th><th>Status</th></tr></thead>
            <tbody>
            @foreach ($siswa as $i => $s)
                @php($n = $s->nilai->first())
                <tr>
                    <td>{{ $i + 1 }}</td><td>{{ $s->nis }}</td><td>{{ $s->nama }}</td>
                    <td class="text-end">{{ $n ? number_format($n->nilai_tugas, 2) : '–' }}</td>
                    <td class="text-end">{{ $n ? number_format($n->nilai_uts, 2) : '–' }}</td>
                    <td class="text-end">{{ $n ? number_format($n->nilai_uas, 2) : '–' }}</td>
                    <td class="text-end fw-semibold">{{ $n ? number_format($n->nilai_akhir, 2) : '–' }}</td>
                    <td>@include('partials.status', ['nilai' => $n?->nilai_akhir, 'kkm' => $kkm])</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white small text-secondary">
        Dinilai {{ $terisi->count() }}/{{ $siswa->count() }} siswa ·
        Rata-rata {{ $terisi->isEmpty() ? '–' : number_format($terisi->avg('nilai_akhir'), 2) }} ·
        Tuntas {{ $terisi->filter(fn ($n) => $n->nilai_akhir >= $kkm)->count() }} ·
        Tertinggi {{ $terisi->isEmpty() ? '–' : number_format($terisi->max('nilai_akhir'), 2) }} ·
        Terendah {{ $terisi->isEmpty() ? '–' : number_format($terisi->min('nilai_akhir'), 2) }}
    </div>
</div>
