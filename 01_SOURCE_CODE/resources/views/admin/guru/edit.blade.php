@extends('layouts.app')
@section('title', 'Edit Guru')
@section('content')
@include('partials.form-crud', [
    'judul' => 'Edit guru '.$guru->nama,
    'menu' => 'Data guru',
    'kembali' => route('admin.guru.index'),
    'aksi' => route('admin.guru.update', $guru),
    'method' => 'PUT',
    'form' => 'admin.guru._form',
])
@endsection
