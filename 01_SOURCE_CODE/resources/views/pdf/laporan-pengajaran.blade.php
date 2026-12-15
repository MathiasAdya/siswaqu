@extends('pdf.layout')
@section('title', 'Laporan Nilai '.$pengajaran->label)
@section('content')
@php
    $kkm = $pengajaran->mapel->kkm;
    $terisi = $siswa->map(fn ($s) => $s->nilai->first())->filter();
@endphp
<h2>Laporan Nilai Mata Pelajaran</h2>
<table class="info">
    <tr><td>Mata pelajaran</td><td>: {{ $pengajaran->mapel->nama_mapel }} ({{ $pengajaran->mapel->kode_mapel }}), KKM {{ $kkm }}</td></tr>
    <tr><td>Kelas</td><td>: {{ $pengajaran->kelas->nama_kelas }}</td></tr>
    <tr><td>Periode</td><td>: {{ $pengajaran->periode }}</td></tr>
    <tr><td>Guru pengampu</td><td>: {{ $pengajaran->guru->nama }} (NIP {{ $pengajaran->guru->nip }})</td></tr>
</table>
<table class="grid">
    <thead><tr><th>No</th><th>NIS</th><th>Nama siswa</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Nilai akhir</th><th>Status</th></tr></thead>
    <tbody>
    @foreach ($siswa as $i => $s)
        @php($n = $s->nilai->first())
        <tr>
            <td class="text-center">{{ $i + 1 }}</td><td>{{ $s->nis }}</td><td>{{ $s->nama }}</td>
            <td class="text-end">{{ $n ? number_format($n->nilai_tugas, 2) : '–' }}</td>
            <td class="text-end">{{ $n ? number_format($n->nilai_uts, 2) : '–' }}</td>
            <td class="text-end">{{ $n ? number_format($n->nilai_uas, 2) : '–' }}</td>
            <td class="text-end"><strong>{{ $n ? number_format($n->nilai_akhir, 2) : '–' }}</strong></td>
            <td class="text-center">
                @if (! $n) Belum dinilai @elseif ($n->nilai_akhir >= $kkm)<span class="ok">Tuntas</span>@else<span class="no">Belum tuntas</span>@endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
<p>Dinilai {{ $terisi->count() }}/{{ $siswa->count() }} siswa · Rata-rata {{ $terisi->isEmpty() ? '–' : number_format($terisi->avg('nilai_akhir'), 2) }} ·
   Tuntas {{ $terisi->filter(fn ($n) => $n->nilai_akhir >= $kkm)->count() }} siswa. Nilai akhir = 30% tugas + 30% UTS + 40% UAS.</p>
<table class="ttd"><tr><td></td><td>Guru Mata Pelajaran,<br><br><br><br>{{ $pengajaran->guru->nama }}</td></tr></table>
@endsection
