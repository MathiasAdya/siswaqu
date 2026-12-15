@extends('layouts.app')
@section('title', 'Edit Kelas')
@section('content')
@include('partials.form-crud', [
    'judul' => 'Edit kelas '.$kelas->nama_kelas,
    'menu' => 'Data kelas',
    'kembali' => route('admin.kelas.index'),
    'aksi' => route('admin.kelas.update', $kelas),
    'method' => 'PUT',
    'form' => 'admin.kelas._form',
])
@endsection
