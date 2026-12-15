@extends('layouts.app')
@section('title', 'Edit Mata Pelajaran')
@section('content')
@include('partials.form-crud', [
    'judul' => 'Edit mata pelajaran '.$mapel->nama_mapel,
    'menu' => 'Mata pelajaran',
    'kembali' => route('admin.mapel.index'),
    'aksi' => route('admin.mapel.update', $mapel),
    'method' => 'PUT',
    'form' => 'admin.mapel._form',
])
@endsection
