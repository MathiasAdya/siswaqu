<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Support\Periode;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Rekap kelas yang diajar guru pada satu periode. */
    public function __invoke(Request $request): View
    {
        $guru = $request->user()->guru;
        $daftarPeriode = Periode::tersedia($guru->pengajaran()->getQuery());
        $periode = Periode::pilih($request->query('periode'), $daftarPeriode);

        $pengajaran = $periode
            ? $periode->terapkan($guru->pengajaran()->getQuery())
                ->with(['kelas' => fn ($q) => $q->withCount('siswa'), 'mapel'])
                ->withCount('nilai')
                ->withAvg('nilai', 'nilai_akhir')
                ->urut()
                ->get()
            : collect();

        $nilai = Nilai::whereIn('pengajaran_id', $pengajaran->pluck('id'))->with('pengajaran.mapel')->get();

        $ringkasan = [
            'pengajaran' => $pengajaran->count(),
            'siswa' => $pengajaran->unique('kelas_id')->sum(fn ($p) => $p->kelas->siswa_count),
            'rata' => $nilai->isEmpty() ? null : round($nilai->avg('nilai_akhir'), 2),
            'belum_tuntas' => $nilai->filter(fn (Nilai $n) => ! $n->tuntas($n->pengajaran->mapel->kkm))->count(),
        ];

        $grafik = [
            'label' => $pengajaran->map->label->values(),
            'rata' => $pengajaran->map(fn ($p) => $p->nilai_avg_nilai_akhir === null ? null : round($p->nilai_avg_nilai_akhir, 2))->values(),
            'kkm' => $pengajaran->map(fn ($p) => $p->mapel->kkm)->values(),
        ];

        return view('guru.dashboard', compact('daftarPeriode', 'periode', 'pengajaran', 'ringkasan', 'grafik'));
    }
}
