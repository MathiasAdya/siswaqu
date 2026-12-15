{{-- Kartu statistik. Params: $label, $value, $icon, $color --}}
<div class="card stat-card border-0 shadow-sm h-100">
    <div class="card-body d-flex align-items-center gap-3">
        <div class="icon bg-{{ $color }}-subtle text-{{ $color }}"><i class="bi bi-{{ $icon }}"></i></div>
        <div>
            <div class="small text-secondary">{{ $label }}</div>
            <div class="fs-4 fw-bold">{{ $value }}</div>
        </div>
    </div>
</div>
