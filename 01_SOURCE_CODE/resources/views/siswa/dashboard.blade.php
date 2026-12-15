@extends('layouts.app')
@section('title', 'Dashboard Siswa')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-0">Halo, {{ $siswa->nama }}</h1>
        <div class="text-secondary small">NIS {{ $siswa->nis }} · Kelas {{ $siswa->kelas->nama_kelas }} · Wali kelas {{ $siswa->kelas->waliKelas->nama ?? '–' }}</div>
    </div>
    @include('partials.periode')
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">@include('partials.stat', ['label' => 'Rata-rata nilai akhir', 'value' => $ringkasan['rata'] === null ? '–' : number_format($ringkasan['rata'], 2), 'icon' => 'graph-up', 'color' => 'primary'])</div>
    <div class="col-6 col-xl-3">@include('partials.stat', ['label' => 'Mata pelajaran dinilai', 'value' => $ringkasan['mapel'], 'icon' => 'book', 'color' => 'info'])</div>
    <div class="col-6 col-xl-3">@include('partials.stat', ['label' => 'Tuntas', 'value' => $ringkasan['tuntas'], 'icon' => 'check-circle', 'color' => 'success'])</div>
    <div class="col-6 col-xl-3">@include('partials.stat', ['label' => 'Belum tuntas', 'value' => $ringkasan['belum_tuntas'], 'icon' => 'exclamation-circle', 'color' => 'danger'])</div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        @include('partials.chart-bar', ['id' => 'grafikNilai', 'judul' => 'Nilai akhir per mata pelajaran', 'namaSeri' => 'Nilai akhir',
            'labels' => $grafik['label']->all(), 'nilai' => $grafik['nilai']->all(), 'kkm' => $grafik['kkm']->all()])
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h2 class="h6 mb-3">Status per mapel</h2>
                <ul class="list-group list-group-flush">
                    @forelse ($nilai as $n)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>{{ $n->pengajaran->mapel->nama_mapel }} <span class="text-secondary small">({{ number_format($n->nilai_akhir, 2) }})</span></span>
                            @include('partials.status', ['nilai' => $n->nilai_akhir, 'kkm' => $n->pengajaran->mapel->kkm])
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-secondary small">Belum ada nilai.</li>
                    @endforelse
                </ul>
                <a href="{{ route('siswa.nilai.index', $periode ? ['periode' => $periode->key()] : []) }}" class="btn btn-outline-primary btn-sm mt-3"><i class="bi bi-card-checklist"></i> Lihat detail nilai</a>
            </div>
        </div>
    </div>
</div>
@endsection
