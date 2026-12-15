<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Pengajaran;
use App\Support\Periode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /** Laporan nilai per kelas: siswa × mapel untuk satu periode. */
    public function index(Request $request): View
    {
        $daftarKelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $kelas = $daftarKelas->firstWhere('id', (int) $request->query('kelas')) ?? $daftarKelas->first();

        $daftarPeriode = Periode::tersedia(Pengajaran::query());
        $periode = Periode::pilih($request->query('periode'), $daftarPeriode);

        $rekap = $kelas && $periode ? $this->rekap($kelas, $periode) : null;

        return view('admin.laporan.index', compact('daftarKelas', 'kelas', 'daftarPeriode', 'periode', 'rekap'));
    }

    public function pdf(Request $request): Response
    {
        $request->validate(['kelas' => ['required', 'integer', 'exists:kelas,id'], 'periode' => ['required', 'string']]);

        $kelas = Kelas::with('waliKelas')->findOrFail($request->query('kelas'));
        $periode = Periode::tersedia(Pengajaran::query())->first(fn (Periode $p) => $p->key() === $request->query('periode'));
        abort_if($periode === null, 404, 'Periode tidak ditemukan.');

        $rekap = $this->rekap($kelas, $periode);

        return Pdf::loadView('pdf.laporan-kelas', compact('kelas', 'periode', 'rekap'))
            ->setPaper('a4', 'landscape')
            ->download('Laporan_Nilai_'.str($kelas->nama_kelas)->slug('_').'_'.$periode->slug().'.pdf');
    }

    /**
     * @return array{pengajaran: \Illuminate\Support\Collection, siswa: \Illuminate\Support\Collection}
     *   siswa->nilai hanya memuat nilai pada pengajaran periode ini.
     */
    private function rekap(Kelas $kelas, Periode $periode): array
    {
        $pengajaran = $periode->terapkan($kelas->pengajaran()->getQuery())
            ->join('mata_pelajaran', 'mata_pelajaran.id', '=', 'pengajaran.mapel_id')
            ->orderBy('mata_pelajaran.kode_mapel')
            ->select('pengajaran.*')
            ->with('mapel', 'guru')
            ->get();

        $siswa = $kelas->siswa()
            ->with(['nilai' => fn ($q) => $q->whereIn('pengajaran_id', $pengajaran->pluck('id'))])
            ->orderBy('nama')
            ->get();

        return compact('pengajaran', 'siswa');
    }
}
