{{-- Kerangka halaman error (403, 404, 419, 500). Berdiri sendiri, tidak butuh user login. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('kode') · My Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary d-flex align-items-center min-vh-100">
<main class="container text-center" style="max-width: 560px">
    <i class="bi bi-@yield('ikon') text-@yield('warna', 'primary')" style="font-size: 4rem"></i>
    <h1 class="display-3 fw-bold mb-0">@yield('kode')</h1>
    <h2 class="h4 mb-3">@yield('judul')</h2>
    <p class="text-secondary">@yield('pesan')</p>
    <div class="d-flex flex-column flex-sm-row justify-content-center gap-2 mt-4">
        <a href="{{ url('/') }}" class="btn btn-primary"><i class="bi bi-house"></i> Kembali ke dashboard</a>
        <a href="javascript:history.back()" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Halaman sebelumnya</a>
    </div>
    <p class="small text-secondary mt-5 mb-0"><i class="bi bi-mortarboard-fill"></i> My Student Portal · Sistem Informasi Akademik</p>
</main>
</body>
</html>
