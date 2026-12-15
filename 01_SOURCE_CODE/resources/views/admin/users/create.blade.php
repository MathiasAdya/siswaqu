@extends('layouts.app')
@section('title', 'Tambah Admin')
@section('content')
@include('partials.form-crud', [
    'judul' => 'Tambah akun admin',
    'menu' => 'Akun user',
    'kembali' => route('admin.users.index'),
    'aksi' => route('admin.users.store'),
    'method' => 'POST',
    'form' => 'admin.users._form',
])
@endsection
