@php
    // Menu per role. Entri milik paket lain hanya muncul bila route-nya sudah ada (aman saat merge).
    $menu = [
        'admin' => [
            ['admin.dashboard', 'speedometer2', 'Dashboard'],
            ['Data master'],
            ['admin.users.index', 'people', 'Akun user'],
            ['admin.kelas.index', 'door-open', 'Kelas'],
            ['admin.mapel.index', 'book', 'Mata pelajaran'],
            ['admin.guru.index', 'person-badge', 'Guru'],
            ['admin.siswa.index', 'mortarboard', 'Siswa'],
            ['admin.pengajaran.index', 'diagram-3', 'Pengajaran'],
            ['Nilai'],
            ['admin.laporan.index', 'file-earmark-bar-graph', 'Laporan nilai'],
        ],
        'guru' => [
            ['guru.dashboard', 'speedometer2', 'Dashboard'],
            ['Nilai'],
            ['guru.nilai.index', 'pencil-square', 'Input nilai'],
            ['guru.laporan.index', 'file-earmark-bar-graph', 'Laporan nilai'],
        ],
        'siswa' => [
            ['siswa.dashboard', 'speedometer2', 'Dashboard'],
            ['Nilai'],
            ['siswa.nilai.index', 'card-checklist', 'Nilai & rapor'],
        ],
    ][$role] ?? [];
@endphp
<ul class="nav flex-column gap-1">
    @foreach ($menu as $item)
        @if (count($item) === 1)
            <li class="nav-heading mt-3 mb-1 px-2">{{ $item[0] }}</li>
        @elseif (Route::has($item[0]))
            @php($pola = Str::endsWith($item[0], '.index') ? Str::beforeLast($item[0], '.').'.*' : $item[0])
            <li class="nav-item">
                <a href="{{ route($item[0]) }}" class="nav-link {{ request()->routeIs($pola) ? 'active' : '' }}">
                    <i class="bi bi-{{ $item[1] }} me-2"></i>{{ $item[2] }}
                </a>
            </li>
        @endif
    @endforeach
    <li class="nav-heading mt-3 mb-1 px-2">Akun</li>
    <li class="nav-item">
        <a href="{{ route('password.edit') }}" class="nav-link {{ request()->routeIs('password.*') ? 'active' : '' }}"><i class="bi bi-key me-2"></i>Ganti password</a>
    </li>
</ul>
