@extends('layouts.app')
@section('title', 'Laporan Nilai')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Laporan nilai per kelas</h1>
    <form method="GET" class="d-flex flex-wrap gap-2 no-print">
        <label for="kelas" class="visually-hidden">Kelas</label>
        <select id="kelas" name="kelas" class="form-select form-select-sm w-auto">
            @foreach ($daftarKelas as $k)
                <option value="{{ $k->id }}" @selected($kelas && $k->id === $kelas->id)>{{ $k->nama_kelas }}</option>
            @endforeach
        </select>
        <label for="periode" class="visually-hidden">Periode</label>
        <select id="periode" name="periode" class="form-select form-select-sm w-auto">
            @foreach ($daftarPeriode as $p)
                <option value="{{ $p->key() }}" @selected($periode && $p->key() === $periode->key())>{{ $p->label() }}</option>
            @endforeach
        </select>
        <button class="btn btn-sm btn-primary"><i class="bi bi-funnel"></i> Tampilkan</button>
        @if ($rekap)
            <a href="{{ route('admin.laporan.pdf', ['kelas' => $kelas->id, 'periode' => $periode->key()]) }}" class="btn btn-sm btn-danger"><i class="bi bi-file-earmark-pdf"></i> Cetak PDF</a>
        @endif
    </form>
</div>

@if (! $rekap)
    <div class="alert alert-info">Belum ada data kelas atau pengajaran.</div>
@elseif ($rekap['pengajaran']->isEmpty())
    <div class="alert alert-info">Kelas {{ $kelas->nama_kelas }} belum memiliki pengajaran pada periode {{ $periode->label() }}.</div>
@else
    <p class="text-secondary small">Kelas <strong>{{ $kelas->nama_kelas }}</strong> · {{ $periode->label() }} · Wali kelas {{ $kelas->waliKelas->nama ?? '–' }}.
        Sel merah = nilai akhir di bawah KKM.</p>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            @include('partials.tabel-kelas', ['rekap' => $rekap])
        </div>
    </div>
@endif
@endsection
