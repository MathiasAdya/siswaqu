{{-- Matriks nilai akhir siswa × mapel untuk satu kelas & periode. Dipakai di halaman dan PDF. Params: $rekap, opsional $pdf --}}
@php($pdf = $pdf ?? false)
<table class="{{ $pdf ? 'grid' : 'table table-sm table-bordered align-middle mb-0' }}">
    <thead class="{{ $pdf ? '' : 'table-light' }}">
        <tr>
            <th>#</th><th>NIS</th><th>Nama siswa</th>
            @foreach ($rekap['pengajaran'] as $p)
                <th class="text-center" title="{{ $p->mapel->nama_mapel }} · {{ $p->guru->nama }}">{{ $p->mapel->kode_mapel }}<br><small>KKM {{ $p->mapel->kkm }}</small></th>
            @endforeach
            <th class="text-center">Rata-rata</th><th class="text-center">Belum tuntas</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($rekap['siswa'] as $i => $s)
        @php($nilaiSiswa = $s->nilai->keyBy('pengajaran_id'))
        <tr>
            <td>{{ $i + 1 }}</td><td>{{ $s->nis }}</td><td class="text-nowrap">{{ $s->nama }}</td>
            @php($belum = 0)
            @foreach ($rekap['pengajaran'] as $p)
                @php($n = $nilaiSiswa->get($p->id))
                @php($kurang = $n && $n->nilai_akhir < $p->mapel->kkm)
                @php($belum += $kurang ? 1 : 0)
                <td class="text-center {{ $kurang ? ($pdf ? 'merah' : 'text-danger fw-semibold bg-danger-subtle') : '' }}">{{ $n ? number_format($n->nilai_akhir, 2) : '–' }}</td>
            @endforeach
            <td class="text-center fw-semibold">{{ $s->nilai->isEmpty() ? '–' : number_format($s->nilai->avg('nilai_akhir'), 2) }}</td>
            <td class="text-center">{{ $belum }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
        <tr class="fw-semibold">
            <td colspan="3" class="text-end">Rata-rata mapel</td>
            @foreach ($rekap['pengajaran'] as $p)
                @php($kolom = $rekap['siswa']->map(fn ($s) => $s->nilai->firstWhere('pengajaran_id', $p->id))->filter())
                <td class="text-center">{{ $kolom->isEmpty() ? '–' : number_format($kolom->avg('nilai_akhir'), 2) }}</td>
            @endforeach
            <td colspan="2"></td>
        </tr>
    </tfoot>
</table>
