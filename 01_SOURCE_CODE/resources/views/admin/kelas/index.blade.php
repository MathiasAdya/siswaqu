@extends('layouts.app')
@section('title', 'Data Kelas')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Data kelas</h1>
        <p class="text-secondary mb-0">Kelola kelas, tingkat, dan wali kelas.</p>
    </div>
    <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah kelas</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <form method="GET" class="row g-2">
            <div class="col-12 col-md-6">
                <label for="q" class="visually-hidden">Cari</label>
                <input type="search" id="q" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama kelas...">
            </div>
            <div class="col-8 col-md-3">
                <label for="tingkat" class="visually-hidden">Tingkat</label>
                <select id="tingkat" name="tingkat" class="form-select form-select-sm">
                    <option value="">Semua tingkat</option>
                    @foreach ([10, 11, 12] as $t)
                        <option value="{{ $t }}" @selected(request('tingkat') == $t)>Tingkat {{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-4 col-md-3 d-flex gap-1">
                <button class="btn btn-sm btn-primary w-100"><i class="bi bi-search"></i> Cari</button>
                @if (request()->hasAny(['q', 'tingkat']))
                    <a href="{{ route('admin.kelas.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset filter"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Nama kelas</th><th class="text-center">Tingkat</th><th>Wali kelas</th><th class="text-center">Siswa</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($kelas as $item)
                <tr>
                    <td>{{ $kelas->firstItem() + $loop->index }}</td>
                    <td class="fw-semibold">{{ $item->nama_kelas }}</td>
                    <td class="text-center">{{ $item->tingkat }}</td>
                    <td>{{ $item->waliKelas->nama ?? '–' }}</td>
                    <td class="text-center"><span class="badge text-bg-secondary">{{ $item->siswa_count }}</span></td>
                    <td>@include('partials.aksi-crud', [
                        'edit' => route('admin.kelas.edit', $item),
                        'hapus' => route('admin.kelas.destroy', $item),
                        'label' => 'kelas '.$item->nama_kelas,
                    ])</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada data kelas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($kelas->hasPages())
        <div class="card-footer bg-white">{{ $kelas->links() }}</div>
    @endif
</div>
@endsection
