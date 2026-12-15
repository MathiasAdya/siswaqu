<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>404 · SISWAQU</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-body-tertiary d-flex align-items-center min-vh-100"><main class="container text-center">
<h1 class="display-1 fw-bold text-secondary">404</h1><p class="lead">{{ $exception->getMessage() ?: 'Halaman tidak ditemukan.' }}</p>
<a href="{{ url('/') }}" class="btn btn-primary">Kembali ke dashboard</a></main></body></html>
