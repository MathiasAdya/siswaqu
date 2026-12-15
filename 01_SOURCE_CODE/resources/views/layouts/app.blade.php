<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · My Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-w: 240px; }
        body { background: #f4f6fa; }
        .sidebar { width: var(--sidebar-w); min-height: 100vh; background: #13315c !important; }
        .sidebar .nav-link { color: #c9d6ea; border-radius: .5rem; padding: .55rem .85rem; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .sidebar .nav-link.active { background: #fff; color: #13315c; font-weight: 600; }
        .sidebar .brand { color: #fff; font-weight: 700; letter-spacing: .5px; }
        .sidebar .nav-heading { color: #8ea6c9; font-size: .72rem; text-transform: uppercase; letter-spacing: 1px; }
        .stat-card .icon { width: 48px; height: 48px; border-radius: .75rem; display: grid; place-items: center; font-size: 1.4rem; }
        .table-nilai input { max-width: 90px; }
        @media (min-width: 992px) {
            .offcanvas-lg.sidebar { position: sticky; top: 0; height: 100vh; }
            /* Warna sidebar tetap penuh sampai bawah walaupun halaman panjang */
            body { background: linear-gradient(to right, #13315c var(--sidebar-w), #f4f6fa var(--sidebar-w)); }
        }
        @media print { .sidebar, .navbar, .no-print { display: none !important; } }
    </style>
    @stack('styles')
</head>
<body>
@php($user = auth()->user())
<div class="d-flex">
    <aside class="sidebar offcanvas-lg offcanvas-start flex-shrink-0 p-3" tabindex="-1" id="sidebar" aria-label="Menu utama">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <a href="{{ route($user->dashboardRoute()) }}" class="brand text-decoration-none text-nowrap" style="font-size:1.08rem"><i class="bi bi-mortarboard-fill me-1"></i> My Student Portal</a>
            <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup menu"></button>
        </div>
        @include('partials.menu', ['role' => $user->role])
    </aside>

    <div class="flex-grow-1 min-vw-0" style="min-width:0">
        <nav class="navbar bg-white border-bottom px-3">
            <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>
            <span class="fw-semibold text-secondary d-none d-sm-inline">@yield('title', 'Dashboard')</span>
            <div class="dropdown ms-auto">
                <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle"></i> {{ $user->name }}
                    <span class="badge text-bg-primary text-capitalize">{{ $user->role }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('password.edit') }}"><i class="bi bi-key"></i> Ganti password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="p-3 p-md-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali isian Anda:</strong>
                    <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
