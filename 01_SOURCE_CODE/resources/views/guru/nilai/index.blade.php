@extends('layouts.app')
@section('title', 'Input Nilai')
@section('content')
<h1 class="h4 mb-1">Input nilai</h1>
<p class="text-secondary">Pilih kelas & mata pelajaran yang Anda ajar untuk mengisi nilai tugas, UTS, dan UAS.</p>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Periode</th><th>Kelas</th><th>Mata pelajaran</th><th class="text-center">KKM</th><th>Progres</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($pengajaran as $p)
                <tr>
                    <td>{{ $p->periode }}</td>
                    <td>{{ $p->kelas->nama_kelas }}</td>
                    <td>{{ $p->mapel->nama_mapel }} <span class="text-secondary small">({{ $p->mapel->kode_mapel }})</span></td>
                    <td class="text-center">{{ $p->mapel->kkm }}</td>
                    <td>
                        @if ($p->nilai_count >= $p->kelas->siswa_count && $p->kelas->siswa_count > 0)
                            <span class="badge text-bg-success">Lengkap {{ $p->nilai_count }}/{{ $p->kelas->siswa_count }}</span>
                        @else
                            <span class="badge text-bg-warning">{{ $p->nilai_count }}/{{ $p->kelas->siswa_count }} siswa</span>
                        @endif
                    </td>
                    <td class="text-end"><a href="{{ route('guru.nilai.edit', $p) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i> Isi nilai</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Anda belum memiliki pengajaran. Hubungi admin.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
