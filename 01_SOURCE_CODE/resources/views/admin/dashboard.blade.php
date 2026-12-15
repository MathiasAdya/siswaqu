@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Dashboard Admin</h1>
    @include('partials.periode')
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">@include('partials.stat', ['label' => 'Jumlah siswa', 'value' => $jumlah['siswa'], 'icon' => 'mortarboard', 'color' => 'primary'])</div>
    <div class="col-6 col-xl-3">@include('partials.stat', ['label' => 'Jumlah guru', 'value' => $jumlah['guru'], 'icon' => 'person-badge', 'color' => 'success'])</div>
    <div class="col-6 col-xl-3">@include('partials.stat', ['label' => 'Jumlah kelas', 'value' => $jumlah['kelas'], 'icon' => 'door-open', 'color' => 'warning'])</div>
    <div class="col-6 col-xl-3">@include('partials.stat', ['label' => 'Mata pelajaran', 'value' => $jumlah['mapel'], 'icon' => 'book', 'color' => 'info'])</div>
</div>

@if ($nilaiPeriode && $nilaiPeriode->total > 0)
    <div class="alert alert-light border small">
        Periode <strong>{{ $periode->label() }}</strong>: {{ $nilaiPeriode->total }} nilai tercatat,
        rata-rata <strong>{{ number_format($nilaiPeriode->rata, 2) }}</strong>,
        {{ $nilaiPeriode->tuntas }} tuntas ({{ number_format($nilaiPeriode->tuntas / $nilaiPeriode->total * 100, 1) }}%).
    </div>
@endif

<div class="row g-3">
    <div class="col-lg-6">
        @include('partials.chart-bar', ['id' => 'grafikKelas', 'judul' => 'Rata-rata nilai akhir per kelas',
            'labels' => $perKelas->pluck('label')->all(), 'nilai' => $perKelas->pluck('rata')->map(fn ($v) => (float) $v)->all()])
    </div>
    <div class="col-lg-6">
        @include('partials.chart-bar', ['id' => 'grafikMapel', 'judul' => 'Rata-rata nilai akhir per mata pelajaran',
            'labels' => $perMapel->pluck('label')->all(), 'nilai' => $perMapel->pluck('rata')->map(fn ($v) => (float) $v)->all()])
    </div>
</div>
@endsection
