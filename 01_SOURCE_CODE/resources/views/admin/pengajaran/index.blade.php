@extends('layouts.app')
@section('title', 'Data Pengajaran')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Data pengajaran</h1>
        <p class="text-secondary mb-0">Guru hanya bisa menginput nilai di kelas &amp; mata pelajaran yang terdaftar di sini.</p>
    </div>
    <a href="{{ route('admin.pengajaran.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah pengajaran</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <form method="GET" class="row g-2">
            <div class="col-12 col-md-4">
                <label for="guru_id" class="visually-hidden">Guru</label>
                <select id="guru_id" name="guru_id" class="form-select form-select-sm">
                    <option value="">Semua guru</option>
                    @foreach ($daftarGuru as $g)
                        <option value="{{ $g->id }}" @selected(request('guru_id') == $g->id)>{{ $g->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="kelas_id" class="visually-hidden">Kelas</label>
                <select id="kelas_id" name="kelas_id" class="form-select form-select-sm">
                    <option value="">Semua kelas</option>
                    @foreach ($daftarKelas as $k)
                        <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="periode" class="visually-hidden">Periode</label>
                <select id="periode" name="periode" class="form-select form-select-sm">
                    <option value="">Semua periode</option>
                    @foreach ($daftarPeriode as $p)
                        <option value="{{ $p->key() }}" @selected($periode && $p->key() === $periode->key())>{{ $p->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button class="btn btn-sm btn-primary w-100"><i class="bi bi-funnel"></i> Filter</button>
                @if (request()->hasAny(['guru_id', 'kelas_id', 'periode']))
                    <a href="{{ route('admin.pengajaran.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset filter"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Periode</th><th>Kelas</th><th>Mata pelajaran</th><th>Guru pengampu</th><th class="text-center">Nilai masuk</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($pengajaran as $item)
                <tr>
                    <td>{{ $pengajaran->firstItem() + $loop->index }}</td>
                    <td class="text-nowrap">{{ $item->periode }}</td>
                    <td class="text-nowrap">{{ $item->kelas->nama_kelas }}</td>
                    <td>{{ $item->mapel->nama_mapel }} <span class="text-secondary small">({{ $item->mapel->kode_mapel }})</span></td>
                    <td class="text-nowrap">{{ $item->guru->nama }}</td>
                    <td class="text-center"><span class="badge text-bg-{{ $item->nilai_count ? 'success' : 'secondary' }}">{{ $item->nilai_count }}</span></td>
                    <td>@include('partials.aksi-crud', [
                        'edit' => route('admin.pengajaran.edit', $item),
                        'hapus' => route('admin.pengajaran.destroy', $item),
                        'label' => 'pengajaran '.$item->mapel->nama_mapel.' di '.$item->kelas->nama_kelas.' ('.$item->periode.')',
                    ])</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada data pengajaran.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($pengajaran->hasPages())
        <div class="card-footer bg-white">{{ $pengajaran->links() }}</div>
    @endif
</div>
@endsection
