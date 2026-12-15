@extends('layouts.app')
@section('title', 'Ganti Password')
@section('content')
<div class="card border-0 shadow-sm" style="max-width: 520px">
    <div class="card-body">
        <h1 class="h5 mb-3">Ganti password</h1>
        <form method="POST" action="{{ route('password.update') }}" novalidate>
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label" for="current_password">Password lama</label>
                <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password baru</label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8">
            </div>
            <div class="mb-3">
                <label class="form-label" for="password_confirmation">Ulangi password baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
            </div>
            <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        </form>
    </div>
</div>
@endsection
