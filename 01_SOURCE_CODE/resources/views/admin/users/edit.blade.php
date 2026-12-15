@extends('layouts.app')
@section('title', 'Edit Akun')
@section('content')
@php
    $awal = ['guru' => 'NIP ('.($user->guru->nip ?? '-').')', 'siswa' => 'NIS ('.($user->siswa->nis ?? '-').')'][$user->role] ?? '"password"';
@endphp
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Akun user</a></li>
    <li class="breadcrumb-item active">Edit</li>
</ol></nav>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">{{ $user->name }}</h1>
    @include('admin.users._role', ['role' => $user->role])
    @if ($user->guru)<span class="text-secondary small">NIP {{ $user->guru->nip }}</span>@endif
    @if ($user->siswa)<span class="text-secondary small">NIS {{ $user->siswa->nis }} · {{ $user->siswa->kelas->nama_kelas ?? '-' }}</span>@endif
</div>

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" novalidate class="card border-0 shadow-sm h-100">
            @csrf @method('PUT')
            <div class="card-header bg-white fw-semibold"><i class="bi bi-person-gear"></i> Data login</div>
            <div class="card-body">
                @include('admin.users._form')
                <div class="form-text mt-2">Role tidak bisa diubah. Nama yang diubah di sini ikut mengubah nama di data {{ $user->role }}.</div>
            </div>
            <div class="card-footer bg-white d-flex justify-content-end gap-2">
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Kembali</a>
                <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            </div>
        </form>
    </div>

    <div class="col-12 col-lg-6">
        <form action="{{ route('admin.users.password', $user) }}" method="POST" novalidate class="card border-0 shadow-sm h-100"
              onsubmit="return confirm('Reset password {{ addslashes($user->name) }}?')">
            @csrf @method('PUT')
            <div class="card-header bg-white fw-semibold"><i class="bi bi-key"></i> Reset password</div>
            <div class="card-body">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="mode" id="mode_default" value="default" @checked(old('mode', 'default') === 'default')>
                    <label class="form-check-label" for="mode_default">Kembalikan ke password awal: <b>{{ $awal }}</b></label>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="mode" id="mode_manual" value="manual" @checked(old('mode') === 'manual')>
                    <label class="form-check-label" for="mode_manual">Tentukan password baru</label>
                </div>
                <div id="password-manual" class="row g-2">
                    <div class="col-12 col-sm-6">
                        <label for="password" class="form-label">Password baru</label>
                        <input type="password" id="password" name="password" minlength="8" class="form-control @error('password') is-invalid @enderror">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="password_confirmation" class="form-label">Ulangi password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                    </div>
                </div>
                <div class="form-text mt-2">Beri tahu pemilik akun lalu minta ia mengganti password lewat menu <i>Ganti password</i>.</div>
            </div>
            <div class="card-footer bg-white d-flex justify-content-end">
                <button class="btn btn-warning"><i class="bi bi-arrow-counterclockwise"></i> Reset password</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Kolom password hanya aktif kalau admin memilih "Tentukan password baru".
    const manual = document.getElementById('password-manual');
    const atur = () => {
        const aktif = document.getElementById('mode_manual').checked;
        manual.classList.toggle('opacity-50', !aktif);
        manual.querySelectorAll('input').forEach(i => i.disabled = !aktif);
    };
    document.querySelectorAll('input[name=mode]').forEach(r => r.addEventListener('change', atur));
    atur();
</script>
@endpush
