@extends('pdf.layout')
@section('title', 'Laporan Nilai Kelas '.$kelas->nama_kelas)
@section('content')
<h2>Laporan Nilai Kelas</h2>
<table class="info">
    <tr><td>Kelas</td><td>: {{ $kelas->nama_kelas }} (tingkat {{ $kelas->tingkat }})</td></tr>
    <tr><td>Periode</td><td>: {{ $periode->label() }}</td></tr>
    <tr><td>Wali kelas</td><td>: {{ $kelas->waliKelas->nama ?? '–' }}</td></tr>
</table>
@if ($rekap['pengajaran']->isEmpty())
    <p>Belum ada pengajaran pada periode ini.</p>
@else
    @include('partials.tabel-kelas', ['rekap' => $rekap, 'pdf' => true])
    <p style="margin-top:6px">Keterangan mapel:
        {{ $rekap['pengajaran']->map(fn ($p) => "{$p->mapel->kode_mapel} = {$p->mapel->nama_mapel} ({$p->guru->nama})")->implode('; ') }}.
        Sel merah = nilai akhir di bawah KKM.</p>
@endif
<table class="ttd"><tr><td></td><td>Wali Kelas,<br><br><br><br>{{ $kelas->waliKelas->nama ?? '........................' }}</td></tr></table>
@endsection
