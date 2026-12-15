@extends('layouts.app')
@section('title', 'Tambah Guru')
@section('content')
@include('partials.form-crud', [
    'judul' => 'Tambah guru',
    'menu' => 'Data guru',
    'kembali' => route('admin.guru.index'),
    'aksi' => route('admin.guru.store'),
    'method' => 'POST',
    'form' => 'admin.guru._form',
])
@endsection
