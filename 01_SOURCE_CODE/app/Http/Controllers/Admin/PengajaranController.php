<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\PesanValidasi;
use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pengajaran;
use App\Support\Periode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Paket B – Pengajaran = penugasan guru mengajar satu mapel di satu kelas pada satu periode (FR-07).
 * Data ini dipakai Paket C (gate "kelola-nilai") untuk membatasi guru hanya mengisi nilai miliknya.
 */
class PengajaranController extends Controller
{
    use PesanValidasi;

    public function index(Request $request): View
    {
        $daftarPeriode = Periode::tersedia(Pengajaran::query());
        $periode = $request->filled('periode') ? Periode::pilih($request->periode, $daftarPeriode) : null;

        $pengajaran = Pengajaran::with(['guru', 'kelas', 'mapel'])
            ->withCount('nilai')
            ->when($request->guru_id, fn ($q, $id) => $q->where('guru_id', $id))
            ->when($request->kelas_id, fn ($q, $id) => $q->where('kelas_id', $id))
            ->when($periode, fn ($q) => $periode->terapkan($q))
            ->urut()
            ->paginate(15)
            ->withQueryString();

        return view('admin.pengajaran.index', array_merge(
            compact('pengajaran', 'daftarPeriode', 'periode'),
            $this->pilihan()
        ));
    }

    public function create(): View
    {
        return view('admin.pengajaran.create', array_merge(
            ['pengajaran' => new Pengajaran(['tahun_ajaran' => $this->tahunAjaranSekarang(), 'semester' => $this->semesterSekarang()])],
            $this->pilihan()
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        Pengajaran::create($this->validasi($request));

        return redirect()->route('admin.pengajaran.index')
            ->with('success', 'Data pengajaran berhasil ditambahkan.');
    }

    public function edit(Pengajaran $pengajaran): View
    {
        return view('admin.pengajaran.edit', array_merge(
            compact('pengajaran'),
            $this->pilihan()
        ));
    }

    public function update(Request $request, Pengajaran $pengajaran): RedirectResponse
    {
        $data = $this->validasi($request, $pengajaran);

        // Nilai terikat ke siswa kelas lama, jadi kelas tidak boleh diganti setelah ada nilai.
        if ((int) $data['kelas_id'] !== $pengajaran->kelas_id && $pengajaran->nilai()->exists()) {
            throw ValidationException::withMessages([
                'kelas_id' => 'Kelas tidak bisa diganti karena pengajaran ini sudah memiliki nilai.',
            ]);
        }

        $pengajaran->update($data);

        return redirect()->route('admin.pengajaran.index')
            ->with('success', 'Data pengajaran berhasil diperbarui.');
    }

    public function destroy(Pengajaran $pengajaran): RedirectResponse
    {
        if ($pengajaran->nilai()->exists()) {
            return back()->with('error', 'Data pengajaran tidak bisa dihapus karena guru sudah menginput nilai.');
        }

        $pengajaran->delete();

        return redirect()->route('admin.pengajaran.index')
            ->with('success', 'Data pengajaran berhasil dihapus.');
    }

    private function validasi(Request $request, ?Pengajaran $pengajaran = null): array
    {
        return $request->validate([
            'guru_id' => ['required', 'exists:guru,id'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'mapel_id' => [
                'required',
                'exists:mata_pelajaran,id',
                // sesuai unique index tabel pengajaran: satu mapel di satu kelas per periode hanya satu guru
                Rule::unique('pengajaran')
                    ->where('kelas_id', $request->kelas_id)
                    ->where('tahun_ajaran', $request->tahun_ajaran)
                    ->where('semester', $request->semester)
                    ->ignore($pengajaran?->id),
            ],
            'tahun_ajaran' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'semester' => ['required', Rule::in(['ganjil', 'genap'])],
        ], $this->pesan() + [
            'mapel_id.unique' => 'Mata pelajaran ini sudah memiliki guru pengampu di kelas dan periode tersebut.',
            'tahun_ajaran.regex' => 'Format tahun ajaran harus seperti 2026/2027.',
        ], [
            'guru_id' => 'Guru',
            'kelas_id' => 'Kelas',
            'mapel_id' => 'Mata pelajaran',
            'tahun_ajaran' => 'Tahun ajaran',
            'semester' => 'Semester',
        ]);
    }

    private function pilihan(): array
    {
        return [
            'daftarGuru' => Guru::orderBy('nama')->get(),
            'daftarKelas' => Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get(),
            'daftarMapel' => MataPelajaran::orderBy('kode_mapel')->get(),
        ];
    }

    /** Tahun ajaran baru dimulai Juli: Desember 2026 → 2026/2027. */
    private function tahunAjaranSekarang(): string
    {
        $tahun = now()->month >= 7 ? now()->year : now()->year - 1;

        return $tahun.'/'.($tahun + 1);
    }

    /** Juli–Desember = ganjil, Januari–Juni = genap. */
    private function semesterSekarang(): string
    {
        return now()->month >= 7 ? 'ganjil' : 'genap';
    }
}
