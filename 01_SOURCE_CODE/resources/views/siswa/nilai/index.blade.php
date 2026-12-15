@extends('layouts.app')
@section('title', 'Nilai Saya')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-0">Nilai saya</h1>
        <div class="text-secondary small">{{ $siswa->nama }} · NIS {{ $siswa->nis }} · Kelas {{ $siswa->kelas->nama_kelas }}</div>
    </div>
    <div class="d-flex gap-2 align-items-center">
        @include('partials.periode')
        @if ($periode)
            <a href="{{ route('siswa.nilai.rapor', ['periode' => $periode->key()]) }}" class="btn btn-danger btn-sm text-nowrap"><i class="bi bi-file-earmark-pdf"></i> Cetak rapor</a>
        @endif
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead class="table-light">
                <tr><th>Kode</th><th>Mata pelajaran</th><th>Guru</th><th class="text-end">Tugas</th><th class="text-end">UTS</th><th class="text-end">UAS</th><th class="text-end">Akhir</th><th class="text-center">KKM</th><th>Status</th></tr>
            </thead>
            <tbody>
            @forelse ($nilai as $n)
                <tr>
                    <td>{{ $n->pengajaran->mapel->kode_mapel }}</td>
                    <td>{{ $n->pengajaran->mapel->nama_mapel }}</td>
                    <td>{{ $n->pengajaran->guru->nama }}</td>
                    <td class="text-end">{{ number_format($n->nilai_tugas, 2) }}</td>
                    <td class="text-end">{{ number_format($n->nilai_uts, 2) }}</td>
                    <td class="text-end">{{ number_format($n->nilai_uas, 2) }}</td>
                    <td class="text-end fw-semibold">{{ number_format($n->nilai_akhir, 2) }}</td>
                    <td class="text-center">{{ $n->pengajaran->mapel->kkm }}</td>
                    <td>@include('partials.status', ['nilai' => $n->nilai_akhir, 'kkm' => $n->pengajaran->mapel->kkm])</td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-secondary py-4">Belum ada nilai.</td></tr>
            @endforelse
            </tbody>
            @if ($nilai->isNotEmpty())
                <tfoot><tr class="fw-semibold"><td colspan="6" class="text-end">Rata-rata</td><td class="text-end">{{ number_format($nilai->avg('nilai_akhir'), 2) }}</td><td colspan="2"></td></tr></tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
