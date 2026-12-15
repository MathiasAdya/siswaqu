<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Support\Periode;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Ringkasan nilai siswa yang login pada satu periode. */
    public function __invoke(Request $request): View
    {
        $siswa = $request->user()->siswa->load('kelas.waliKelas');
        $daftarPeriode = $siswa->periodeNilai();
        $periode = Periode::pilih($request->query('periode'), $daftarPeriode);
        $nilai = $periode ? $siswa->nilaiPeriode($periode) : collect();

        $tuntas = $nilai->filter(fn (Nilai $n) => $n->tuntas($n->pengajaran->mapel->kkm))->count();
        $ringkasan = [
            'rata' => $nilai->isEmpty() ? null : round($nilai->avg('nilai_akhir'), 2),
            'mapel' => $nilai->count(),
            'tuntas' => $tuntas,
            'belum_tuntas' => $nilai->count() - $tuntas,
        ];

        $grafik = [
            'label' => $nilai->map(fn ($n) => $n->pengajaran->mapel->nama_mapel)->values(),
            'nilai' => $nilai->pluck('nilai_akhir')->values(),
            'kkm' => $nilai->map(fn ($n) => $n->pengajaran->mapel->kkm)->values(),
        ];

        return view('siswa.dashboard', compact('siswa', 'daftarPeriode', 'periode', 'nilai', 'ringkasan', 'grafik'));
    }
}
