{{-- Kerangka halaman tambah/edit data master. Pesan error ringkas sudah ditampilkan layout.
     Params: $judul, $menu (teks breadcrumb), $kembali (URL daftar), $aksi (URL form), $method (POST|PUT), $form (nama view isian) --}}
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="{{ $kembali }}">{{ $menu }}</a></li>
    <li class="breadcrumb-item active">{{ $method === 'POST' ? 'Tambah' : 'Edit' }}</li>
</ol></nav>
<h1 class="h4 mb-3">{{ $judul }}</h1>

<form action="{{ $aksi }}" method="POST" novalidate>
    @csrf
    @if ($method !== 'POST') @method($method) @endif
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @include($form)
        </div>
        <div class="card-footer bg-white d-flex flex-column flex-sm-row justify-content-end gap-2">
            <a href="{{ $kembali }}" class="btn btn-outline-secondary">Batal</a>
            <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </div>
</form>
