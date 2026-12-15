<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>@yield('title')</title>
<style>
    @page { margin: 28px 32px; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #191919; }
    .kop { border-bottom: 2px solid #13315c; padding-bottom: 6px; margin-bottom: 12px; }
    .kop h1 { margin: 0; font-size: 16px; color: #13315c; }
    .kop p { margin: 2px 0 0; color: #666; }
    h2 { font-size: 13px; text-align: center; margin: 0 0 10px; text-transform: uppercase; }
    table.info td { padding: 1px 8px 1px 0; }
    table.grid { width: 100%; border-collapse: collapse; margin-top: 8px; }
    table.grid th, table.grid td { border: 1px solid #999; padding: 4px 5px; }
    table.grid th { background: #e8eef7; }
    .text-center { text-align: center; } .text-end { text-align: right; } .text-nowrap { white-space: nowrap; }
    .merah { color: #b42318; font-weight: bold; background: #fde8e8; }
    .ok { color: #067647; font-weight: bold; } .no { color: #b42318; font-weight: bold; }
    .ttd { width: 100%; margin-top: 28px; } .ttd td { width: 50%; text-align: center; vertical-align: top; }
    .footer { position: fixed; bottom: -14px; left: 0; right: 0; font-size: 8px; color: #888; }
</style>
</head>
<body>
<div class="kop">
    <h1>My Student Portal – Sistem Informasi Akademik</h1>
    <p>Dokumen dibuat otomatis pada {{ now()->translatedFormat('d F Y H:i') }} WIB</p>
</div>
@yield('content')
<div class="footer">My Student Portal · @yield('title')</div>
</body>
</html>
