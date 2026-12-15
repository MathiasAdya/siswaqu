@extends('layouts.app')
@section('title', 'Tambah Mata Pelajaran')
@section('content')
@include('partials.form-crud', [
    'judul' => 'Tambah mata pelajaran',
    'menu' => 'Mata pelajaran',
    'kembali' => route('admin.mapel.index'),
    'aksi' => route('admin.mapel.store'),
    'method' => 'POST',
    'form' => 'admin.mapel._form',
])
@endsection
