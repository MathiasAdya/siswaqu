{{-- Badge status ketuntasan. Params: $nilai (float|null), $kkm --}}
@if ($nilai === null)
    <span class="badge text-bg-secondary">Belum dinilai</span>
@elseif ($nilai >= $kkm)
    <span class="badge text-bg-success">Tuntas</span>
@else
    <span class="badge text-bg-danger">Belum tuntas</span>
@endif
