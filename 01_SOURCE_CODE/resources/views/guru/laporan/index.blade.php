@extends('layouts.app')
@section('title', 'Laporan Nilai')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Laporan nilai kelas yang diajar</h1>
    @if ($pengajaran)
        <form method="GET" class="d-flex gap-2 no-print">
            <label for="pengajaran" class="visually-hidden">Pengajaran</label>
            <select id="pengajaran" name="pengajaran" class="form-select form-select-sm" onchange="this.form.submit()">
                @foreach ($daftar as $p)
                    <option value="{{ $p->id }}" @selected($p->id === $pengajaran->id)>{{ $p->label }} ({{ $p->periode }})</option>
                @endforeach
            </select>
            <noscript><button class="btn btn-sm btn-primary">Tampilkan</button></noscript>
        </form>
    @endif
</div>

@if (! $pengajaran)
    <div class="alert alert-info">Anda belum memiliki pengajaran.</div>
@else
    @include('partials.tabel-pengajaran', ['pengajaran' => $pengajaran, 'siswa' => $siswa,
        'aksi' => route('guru.laporan.pdf', $pengajaran)])
@endif
@endsection
