@extends('pdf.layout')
@section('title', 'Rapor '.$siswa->nama)
@section('content')
<h2>Laporan Hasil Belajar (Rapor)</h2>
<table class="info">
    <tr><td>Nama</td><td>: {{ $siswa->nama }}</td><td style="padding-left:40px">Kelas</td><td>: {{ $siswa->kelas->nama_kelas }}</td></tr>
    <tr><td>NIS</td><td>: {{ $siswa->nis }}</td><td style="padding-left:40px">Periode</td><td>: {{ $periode->label() }}</td></tr>
</table>
<table class="grid">
    <thead><tr><th>No</th><th>Mata pelajaran</th><th>KKM</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Nilai akhir</th><th>Keterangan</th></tr></thead>
    <tbody>
    @foreach ($nilai as $i => $n)
        @php($kkm = $n->pengajaran->mapel->kkm)
        <tr>
            <td class="text-center">{{ $i + 1 }}</td>
            <td>{{ $n->pengajaran->mapel->nama_mapel }}</td>
            <td class="text-center">{{ $kkm }}</td>
            <td class="text-end">{{ number_format($n->nilai_tugas, 2) }}</td>
            <td class="text-end">{{ number_format($n->nilai_uts, 2) }}</td>
            <td class="text-end">{{ number_format($n->nilai_uas, 2) }}</td>
            <td class="text-end"><strong>{{ number_format($n->nilai_akhir, 2) }}</strong></td>
            <td class="text-center">@if ($n->tuntas($kkm))<span class="ok">Tuntas</span>@else<span class="no">Belum tuntas</span>@endif</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot><tr><th colspan="6" class="text-end">Rata-rata</th><th class="text-end">{{ $nilai->isEmpty() ? '–' : number_format($nilai->avg('nilai_akhir'), 2) }}</th><th></th></tr></tfoot>
</table>
<table class="ttd"><tr>
    <td>Orang Tua/Wali,<br><br><br><br>........................</td>
    <td>Wali Kelas,<br><br><br><br>{{ $siswa->kelas->waliKelas->nama ?? '........................' }}</td>
</tr></table>
@endsection
