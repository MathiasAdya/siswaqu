@extends('layouts.app')
@section('title', 'Dashboard Guru')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Selamat datang, {{ auth()->user()->guru->nama }}</h1>
    @include('partials.periode')
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">@include('partials.stat', ['label' => 'Kelas & mapel diajar', 'value' => $ringkasan['pengajaran'], 'icon' => 'diagram-3', 'color' => 'primary'])</div>
    <div class="col-6 col-xl-3">@include('partials.stat', ['label' => 'Siswa diajar', 'value' => $ringkasan['siswa'], 'icon' => 'people', 'color' => 'success'])</div>
    <div class="col-6 col-xl-3">@include('partials.stat', ['label' => 'Rata-rata nilai', 'value' => $ringkasan['rata'] === null ? '–' : number_format($ringkasan['rata'], 2), 'icon' => 'graph-up', 'color' => 'info'])</div>
    <div class="col-6 col-xl-3">@include('partials.stat', ['label' => 'Nilai belum tuntas', 'value' => $ringkasan['belum_tuntas'], 'icon' => 'exclamation-circle', 'color' => 'danger'])</div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        @include('partials.chart-bar', ['id' => 'grafikPengajaran', 'judul' => 'Rata-rata nilai akhir per kelas yang diajar',
            'labels' => $grafik['label']->all(), 'nilai' => $grafik['rata']->all(), 'kkm' => $grafik['kkm']->all()])
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h2 class="h6 mb-3">Progres pengisian nilai</h2>
                @forelse ($pengajaran as $p)
                    @php($persen = $p->kelas->siswa_count ? round($p->nilai_count / $p->kelas->siswa_count * 100) : 0)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small">
                            <a href="{{ route('guru.nilai.edit', $p) }}">{{ $p->label }}</a>
                            <span class="text-secondary">{{ $p->nilai_count }}/{{ $p->kelas->siswa_count }} siswa</span>
                        </div>
                        <div class="progress" role="progressbar" aria-label="Progres {{ $p->label }}" aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100" style="height:8px">
                            <div class="progress-bar {{ $persen === 100 ? 'bg-success' : '' }}" style="width: {{ $persen }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">Belum ada pengajaran. Hubungi admin.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
