<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Support\Periode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class NilaiController extends Controller
{
    /** Tabel nilai milik siswa yang login (FR-09). Siswa tidak bisa memilih siswa lain. */
    public function index(Request $request): View
    {
        $siswa = $request->user()->siswa->load('kelas');
        $daftarPeriode = $siswa->periodeNilai();
        $periode = Periode::pilih($request->query('periode'), $daftarPeriode);
        $nilai = $periode ? $siswa->nilaiPeriode($periode) : collect();

        return view('siswa.nilai.index', compact('siswa', 'daftarPeriode', 'periode', 'nilai'));
    }

    /** Rapor PDF milik siswa sendiri untuk satu periode. */
    public function rapor(Request $request): Response
    {
        $siswa = $request->user()->siswa->load('kelas.waliKelas');
        $periode = Periode::pilih($request->query('periode'), $siswa->periodeNilai());
        abort_if($periode === null, 404, 'Belum ada nilai untuk dicetak.');

        $nilai = $siswa->nilaiPeriode($periode);

        return Pdf::loadView('pdf.rapor', compact('siswa', 'periode', 'nilai'))
            ->setPaper('a4')
            ->download('Rapor_'.$siswa->nis.'_'.$periode->slug().'.pdf');
    }
}
