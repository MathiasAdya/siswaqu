@extends('layouts.app')
@section('title', 'Akun User')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Akun user</h1>
        <p class="text-secondary mb-0">Akun guru dan siswa dibuat otomatis dari menu Guru/Siswa. Di sini admin mengubah data login dan me-reset password.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> Tambah admin</a>
</div>

<div class="row g-2 mb-3">
    @foreach (['admin' => ['shield-lock', 'danger'], 'guru' => ['person-badge', 'primary'], 'siswa' => ['mortarboard', 'success']] as $role => [$ikon, $warna])
        <div class="col-4">
            <a href="{{ route('admin.users.index', ['role' => $role]) }}" class="card border-0 shadow-sm text-decoration-none h-100 {{ request('role') === $role ? 'border border-2 border-'.$warna : '' }}">
                <div class="card-body py-2 px-3 d-flex align-items-center gap-2">
                    <i class="bi bi-{{ $ikon }} fs-4 text-{{ $warna }}"></i>
                    <div><div class="fw-bold fs-5 lh-1 text-body">{{ $jumlah[$role] ?? 0 }}</div><small class="text-secondary text-capitalize">{{ $role }}</small></div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <form method="GET" class="row g-2">
            <div class="col-12 col-md-6">
                <label for="q" class="visually-hidden">Cari</label>
                <input type="search" id="q" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama atau email...">
            </div>
            <div class="col-8 col-md-3">
                <label for="role" class="visually-hidden">Role</label>
                <select id="role" name="role" class="form-select form-select-sm">
                    <option value="">Semua role</option>
                    @foreach (['admin', 'guru', 'siswa'] as $r)
                        <option value="{{ $r }}" @selected(request('role') === $r)>{{ ucfirst($r) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-4 col-md-3 d-flex gap-1">
                <button class="btn btn-sm btn-primary w-100"><i class="bi bi-search"></i> Cari</button>
                @if (request('q') || request('role'))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset filter"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Nama</th><th class="d-none d-md-table-cell">Email</th><th>Role</th>
                    <th class="d-none d-lg-table-cell">Identitas</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($users as $item)
                <tr>
                    <td>{{ $users->firstItem() + $loop->index }}</td>
                    <td>
                        <div class="fw-semibold text-nowrap">{{ $item->name }}
                            @if ($item->is(auth()->user()))<span class="badge text-bg-light border">Anda</span>@endif
                        </div>
                        <small class="text-secondary d-md-none">{{ $item->email }}</small>
                    </td>
                    <td class="d-none d-md-table-cell">{{ $item->email }}</td>
                    <td>@include('admin.users._role', ['role' => $item->role])</td>
                    <td class="d-none d-lg-table-cell small text-secondary">
                        @if ($item->guru) NIP {{ $item->guru->nip }}
                        @elseif ($item->siswa) NIS {{ $item->siswa->nis }} · {{ $item->siswa->kelas->nama_kelas ?? '-' }}
                        @else – @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('admin.users.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit & reset password">
                                <i class="bi bi-key"></i><span class="d-none d-xl-inline"> Edit / Reset</span></a>
                            @if ($item->role === 'admin' && ! $item->is(auth()->user()))
                                <form action="{{ route('admin.users.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus akun admin {{ addslashes($item->name) }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Tidak ada akun yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($users->hasPages())
        <div class="card-footer bg-white">{{ $users->links() }}</div>
    @endif
</div>
@endsection
