@extends('layouts.app')
@section('title', 'Data Guru')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Data guru</h1>
        <p class="text-secondary mb-0">Setiap guru otomatis memiliki akun login dengan password awal = NIP.</p>
    </div>
    <a href="{{ route('admin.guru.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah guru</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <form method="GET" class="row g-2">
            <div class="col-8 col-md-9">
                <label for="q" class="visually-hidden">Cari</label>
                <input type="search" id="q" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama atau NIP...">
            </div>
            <div class="col-4 col-md-3 d-flex gap-1">
                <button class="btn btn-sm btn-primary w-100"><i class="bi bi-search"></i> Cari</button>
                @if (request('q'))
                    <a href="{{ route('admin.guru.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset filter"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>NIP</th><th>Nama</th><th class="d-none d-md-table-cell">Email</th><th class="text-center">L/P</th>
                    <th class="d-none d-lg-table-cell">No. HP</th><th class="text-center">Pengajaran</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($guru as $item)
                <tr>
                    <td>{{ $guru->firstItem() + $loop->index }}</td>
                    <td class="text-nowrap">{{ $item->nip }}</td>
                    <td class="fw-semibold text-nowrap">{{ $item->nama }}</td>
                    <td class="d-none d-md-table-cell">{{ $item->user->email ?? '–' }}</td>
                    <td class="text-center">{{ $item->jenis_kelamin }}</td>
                    <td class="d-none d-lg-table-cell">{{ $item->no_hp ?: '–' }}</td>
                    <td class="text-center"><span class="badge text-bg-secondary">{{ $item->pengajaran_count }}</span></td>
                    <td>@include('partials.aksi-crud', [
                        'edit' => route('admin.guru.edit', $item),
                        'hapus' => route('admin.guru.destroy', $item),
                        'label' => 'guru '.$item->nama.' beserta akunnya',
                    ])</td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-secondary py-4">Belum ada data guru.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($guru->hasPages())
        <div class="card-footer bg-white">{{ $guru->links() }}</div>
    @endif
</div>
@endsection
