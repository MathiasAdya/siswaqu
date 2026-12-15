<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Pengajaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /** Pilih salah satu pengajaran milik guru → tampil laporan nilainya. */
    public function index(Request $request): View
    {
        $daftar = $request->user()->guru->pengajaran()->with('kelas', 'mapel')->urut()->get();

        $pengajaran = $daftar->firstWhere('id', (int) $request->query('pengajaran')) ?? $daftar->first();
        $siswa = $pengajaran?->siswaDenganNilai() ?? collect();

        return view('guru.laporan.index', compact('daftar', 'pengajaran', 'siswa'));
    }

    public function pdf(Pengajaran $pengajaran): Response
    {
        Gate::authorize('kelola-nilai', $pengajaran);

        $pengajaran->load('kelas.waliKelas', 'mapel', 'guru');
        $siswa = $pengajaran->siswaDenganNilai();

        return Pdf::loadView('pdf.laporan-pengajaran', compact('pengajaran', 'siswa'))
            ->setPaper('a4')
            ->download('Laporan_Nilai_'.str($pengajaran->label)->slug('_').'.pdf');
    }
}
