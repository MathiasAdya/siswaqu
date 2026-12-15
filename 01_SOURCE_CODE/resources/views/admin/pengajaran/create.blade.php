@extends('layouts.app')
@section('title', 'Tambah Pengajaran')
@section('content')
@include('partials.form-crud', [
    'judul' => 'Tambah pengajaran',
    'menu' => 'Data pengajaran',
    'kembali' => route('admin.pengajaran.index'),
    'aksi' => route('admin.pengajaran.store'),
    'method' => 'POST',
    'form' => 'admin.pengajaran._form',
])
@endsection
