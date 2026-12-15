@extends('layouts.app')
@section('title', 'Tambah Kelas')
@section('content')
@include('partials.form-crud', [
    'judul' => 'Tambah kelas',
    'menu' => 'Data kelas',
    'kembali' => route('admin.kelas.index'),
    'aksi' => route('admin.kelas.store'),
    'method' => 'POST',
    'form' => 'admin.kelas._form',
])
@endsection
