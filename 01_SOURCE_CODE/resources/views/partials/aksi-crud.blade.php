{{-- Tombol Edit + Hapus (dengan konfirmasi) di satu baris tabel data master.
     Params: $edit (URL), $hapus (URL), $label (teks yang akan dihapus) --}}
<div class="d-flex gap-1 justify-content-end">
    <a href="{{ $edit }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i><span class="d-none d-xl-inline"> Edit</span></a>
    <form action="{{ $hapus }}" method="POST" onsubmit="return confirm('Hapus {{ addslashes($label) }}? Data yang dihapus tidak bisa dikembalikan.')">
        @csrf @method('DELETE')
        <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i><span class="d-none d-xl-inline"> Hapus</span></button>
    </form>
</div>
