@extends('layouts.app')
@section('title', 'Mata Pelajaran')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Mata pelajaran</h1>
        <p class="text-secondary mb-0">Kelola kode, nama, dan KKM mata pelajaran.</p>
    </div>
    <a href="{{ route('admin.mapel.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah mapel</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <form method="GET" class="row g-2">
            <div class="col-8 col-md-9">
                <label for="q" class="visually-hidden">Cari</label>
                <input type="search" id="q" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari kode atau nama mapel...">
            </div>
            <div class="col-4 col-md-3 d-flex gap-1">
                <button class="btn btn-sm btn-primary w-100"><i class="bi bi-search"></i> Cari</button>
                @if (request('q'))
                    <a href="{{ route('admin.mapel.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset filter"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Kode</th><th>Nama mata pelajaran</th><th class="text-center">KKM</th><th class="text-center">Dipakai</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($mapel as $item)
                <tr>
                    <td>{{ $mapel->firstItem() + $loop->index }}</td>
                    <td><code>{{ $item->kode_mapel }}</code></td>
                    <td class="fw-semibold">{{ $item->nama_mapel }}</td>
                    <td class="text-center">{{ $item->kkm }}</td>
                    <td class="text-center"><span class="badge text-bg-secondary">{{ $item->pengajaran_count }} pengajaran</span></td>
                    <td>@include('partials.aksi-crud', [
                        'edit' => route('admin.mapel.edit', $item),
                        'hapus' => route('admin.mapel.destroy', $item),
                        'label' => 'mata pelajaran '.$item->nama_mapel,
                    ])</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada data mata pelajaran.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($mapel->hasPages())
        <div class="card-footer bg-white">{{ $mapel->links() }}</div>
    @endif
</div>
@endsection
