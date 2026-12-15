@extends('layouts.app')
@section('title', 'Tambah Siswa')
@section('content')
@include('partials.form-crud', [
    'judul' => 'Tambah siswa',
    'menu' => 'Data siswa',
    'kembali' => route('admin.siswa.index'),
    'aksi' => route('admin.siswa.store'),
    'method' => 'POST',
    'form' => 'admin.siswa._form',
])
@endsection
