@php($warna = ['admin' => 'danger', 'guru' => 'primary', 'siswa' => 'success'][$role] ?? 'secondary')
<span class="badge text-bg-{{ $warna }} text-capitalize">{{ $role }}</span>
