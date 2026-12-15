@extends('layouts.app')
@section('title', 'Edit Pengajaran')
@section('content')
@include('partials.form-crud', [
    'judul' => 'Edit pengajaran '.$pengajaran->mapel->nama_mapel.' · '.$pengajaran->kelas->nama_kelas,
    'menu' => 'Data pengajaran',
    'kembali' => route('admin.pengajaran.index'),
    'aksi' => route('admin.pengajaran.update', $pengajaran),
    'method' => 'PUT',
    'form' => 'admin.pengajaran._form',
])
@endsection
