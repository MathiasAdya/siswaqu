@extends('layouts.app')
@section('title', 'Data Siswa')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Data siswa</h1>
        <p class="text-secondary mb-0">{{ $siswa->total() }} siswa ditemukan. Setiap siswa otomatis memiliki akun login dengan password awal = NIS.</p>
    </div>
    <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah siswa</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <form method="GET" class="row g-2">
            <div class="col-12 col-md-6">
                <label for="q" class="visually-hidden">Cari</label>
                <input type="search" id="q" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama atau NIS...">
            </div>
            <div class="col-8 col-md-3">
                <label for="kelas_id" class="visually-hidden">Kelas</label>
                <select id="kelas_id" name="kelas_id" class="form-select form-select-sm">
                    <option value="">Semua kelas</option>
                    @foreach ($daftarKelas as $k)
                        <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-4 col-md-3 d-flex gap-1">
                <button class="btn btn-sm btn-primary w-100"><i class="bi bi-search"></i> Cari</button>
                @if (request()->hasAny(['q', 'kelas_id']))
                    <a href="{{ route('admin.siswa.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset filter"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>NIS</th><th>Nama</th><th>Kelas</th><th class="text-center">L/P</th>
                    <th class="d-none d-md-table-cell">Tanggal lahir</th><th class="d-none d-lg-table-cell">Email</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($siswa as $item)
                <tr>
                    <td>{{ $siswa->firstItem() + $loop->index }}</td>
                    <td>{{ $item->nis }}</td>
                    <td class="fw-semibold text-nowrap">{{ $item->nama }}</td>
                    <td class="text-nowrap">{{ $item->kelas->nama_kelas ?? '–' }}</td>
                    <td class="text-center">{{ $item->jenis_kelamin }}</td>
                    <td class="d-none d-md-table-cell">{{ $item->tanggal_lahir?->format('d/m/Y') ?? '–' }}</td>
                    <td class="d-none d-lg-table-cell">{{ $item->user->email ?? '–' }}</td>
                    <td>@include('partials.aksi-crud', [
                        'edit' => route('admin.siswa.edit', $item),
                        'hapus' => route('admin.siswa.destroy', $item),
                        'label' => 'siswa '.$item->nama.' beserta akunnya',
                    ])</td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-secondary py-4">Data siswa tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($siswa->hasPages())
        <div class="card-footer bg-white">{{ $siswa->links() }}</div>
    @endif
</div>
@endsection
