{{--
    Grafik batang rata-rata nilai (Chart.js) + tabel data sebagai alternatif aksesibel.
    Params: $id, $judul, $labels (array), $nilai (array, boleh null), opsional $kkm (array garis KKM), $namaSeri
--}}
<div class="card border-0 shadow-sm h-100">
    <div class="card-body">
        <h2 class="h6 mb-3">{{ $judul }}</h2>
        @if (count($labels) === 0)
            <p class="text-secondary small mb-0">Belum ada nilai pada periode ini.</p>
        @else
            <div style="position:relative; height:{{ max(240, min(420, count($labels) * 42)) }}px">
                <canvas id="{{ $id }}" role="img" aria-label="{{ $judul }}"></canvas>
            </div>
            <details class="mt-2 small">
                <summary class="text-secondary">Lihat tabel data</summary>
                <table class="table table-sm mt-2 mb-0">
                    <thead><tr><th>Label</th><th class="text-end">{{ $namaSeri ?? 'Rata-rata' }}</th>@isset($kkm)<th class="text-end">KKM</th>@endisset</tr></thead>
                    <tbody>
                    @foreach ($labels as $i => $label)
                        <tr><td>{{ $label }}</td><td class="text-end">{{ $nilai[$i] === null ? '–' : number_format($nilai[$i], 2) }}</td>@isset($kkm)<td class="text-end">{{ $kkm[$i] }}</td>@endisset</tr>
                    @endforeach
                    </tbody>
                </table>
            </details>
        @endif
    </div>
</div>
@if (count($labels) > 0)
    @once
        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
            <script>
                // Satu seri batang (biru) + opsional penanda KKM per baris.
                window.siswaquBar = function (id, labels, values, kkm, namaSeri) {
                    const datasets = [{
                        type: 'bar', label: namaSeri, data: values, backgroundColor: '#257de0',
                        borderRadius: 4, borderSkipped: 'start', maxBarThickness: 28, order: 2,
                    }];
                    if (kkm) {
                        datasets.push({
                            // penanda KKM: garis tegak pendek di tiap baris
                            type: 'line', label: 'KKM', data: kkm, indexAxis: 'y', showLine: false, order: 1,
                            pointStyle: 'line', rotation: 90, pointRadius: 13, pointHoverRadius: 15, pointHitRadius: 14,
                            borderColor: '#191919', pointBorderWidth: 3,
                        });
                    }
                    new Chart(document.getElementById(id), {
                        type: 'bar',
                        data: { labels, datasets },
                        options: {
                            indexAxis: 'y', maintainAspectRatio: false, animation: false,
                            interaction: { mode: 'index', axis: 'y', intersect: false },
                            scales: {
                                x: { min: 0, max: 100, grid: { color: '#eeeeee' }, ticks: { color: '#666666' } },
                                y: { grid: { display: false }, ticks: { color: '#191919' } },
                            },
                            plugins: {
                                legend: { display: !!kkm, labels: { color: '#191919', usePointStyle: true } },
                                tooltip: { callbacks: { label: c => `${c.dataset.label}: ${c.parsed.x ?? '–'}` } },
                            },
                        },
                    });
                };
            </script>
        @endpush
    @endonce
    @push('scripts')
        <script>siswaquBar(@json($id), @json($labels), @json($nilai), @json($kkm ?? null), @json($namaSeri ?? 'Rata-rata'));</script>
    @endpush
@endif
