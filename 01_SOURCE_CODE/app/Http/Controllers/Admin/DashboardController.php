<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Pengajaran;
use App\Models\Siswa;
use App\Support\Periode;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Rekap semua data: kartu jumlah + grafik rata-rata nilai per kelas & per mapel (FR-10). */
    public function __invoke(Request $request): View
    {
        $jumlah = [
            'siswa' => Siswa::count(),
            'guru' => Guru::count(),
            'kelas' => Kelas::count(),
            'mapel' => MataPelajaran::count(),
        ];

        $daftarPeriode = Periode::tersedia(Pengajaran::has('nilai'));
        $periode = Periode::pilih($request->query('periode'), $daftarPeriode);

        $perKelas = $periode ? $this->rataRata($periode, 'kelas', 'kelas_id', 'nama_kelas') : collect();
        $perMapel = $periode ? $this->rataRata($periode, 'mata_pelajaran', 'mapel_id', 'nama_mapel') : collect();

        $nilaiPeriode = $periode
            ? $periode->terapkan(Nilai::join('pengajaran', 'pengajaran.id', '=', 'nilai.pengajaran_id')
                ->join('mata_pelajaran', 'mata_pelajaran.id', '=', 'pengajaran.mapel_id'))
                ->selectRaw('COUNT(*) AS total, SUM(nilai.nilai_akhir >= mata_pelajaran.kkm) AS tuntas, AVG(nilai.nilai_akhir) AS rata')
                ->toBase()->first()
            : null;

        return view('admin.dashboard', compact('jumlah', 'daftarPeriode', 'periode', 'perKelas', 'perMapel', 'nilaiPeriode'));
    }

    /** Rata-rata nilai akhir dikelompokkan per kelas atau per mapel pada satu periode. */
    private function rataRata(Periode $periode, string $tabel, string $fk, string $kolomLabel)
    {
        return $periode->terapkan(Nilai::query()->toBase()
            ->join('pengajaran', 'pengajaran.id', '=', 'nilai.pengajaran_id')
            ->join($tabel, "$tabel.id", '=', "pengajaran.$fk"))
            ->groupBy("$tabel.id", "$tabel.$kolomLabel")
            ->orderBy("$tabel.$kolomLabel")
            ->selectRaw("$tabel.$kolomLabel AS label, ROUND(AVG(nilai.nilai_akhir), 2) AS rata")
            ->get();
    }
}
