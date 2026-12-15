@extends('layouts.app')
@section('title', 'Edit Siswa')
@section('content')
@include('partials.form-crud', [
    'judul' => 'Edit siswa '.$siswa->nama,
    'menu' => 'Data siswa',
    'kembali' => route('admin.siswa.index'),
    'aksi' => route('admin.siswa.update', $siswa),
    'method' => 'PUT',
    'form' => 'admin.siswa._form',
])
@endsection
