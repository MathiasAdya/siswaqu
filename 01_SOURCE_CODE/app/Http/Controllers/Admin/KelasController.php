<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\PesanValidasi;
use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Paket B – CRUD kelas beserta wali kelasnya (FR-03). */
class KelasController extends Controller
{
    use PesanValidasi;

    public function index(Request $request): View
    {
        $kelas = Kelas::with('waliKelas')
            ->withCount('siswa')
            ->when($request->q, fn ($q, $cari) => $q->where('nama_kelas', 'like', "%{$cari}%"))
            ->when($request->tingkat, fn ($q, $t) => $q->where('tingkat', $t))
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kelas.index', compact('kelas'));
    }

    public function create(): View
    {
        return view('admin.kelas.create', [
            'kelas' => new Kelas(),
            'daftarGuru' => Guru::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $kelas = Kelas::create($this->validasi($request));

        return redirect()->route('admin.kelas.index')
            ->with('success', "Kelas {$kelas->nama_kelas} berhasil ditambahkan.");
    }

    public function edit(Kelas $kelas): View
    {
        return view('admin.kelas.edit', [
            'kelas' => $kelas,
            'daftarGuru' => Guru::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Kelas $kelas): RedirectResponse
    {
        $kelas->update($this->validasi($request, $kelas));

        return redirect()->route('admin.kelas.index')
            ->with('success', "Kelas {$kelas->nama_kelas} berhasil diperbarui.");
    }

    public function destroy(Kelas $kelas): RedirectResponse
    {
        if ($kelas->siswa()->exists() || $kelas->pengajaran()->exists()) {
            return back()->with('error', "Kelas {$kelas->nama_kelas} tidak bisa dihapus karena masih memiliki siswa atau data pengajaran.");
        }

        $kelas->delete();

        return redirect()->route('admin.kelas.index')
            ->with('success', "Kelas {$kelas->nama_kelas} berhasil dihapus.");
    }

    private function validasi(Request $request, ?Kelas $kelas = null): array
    {
        return $request->validate([
            'nama_kelas' => ['required', 'string', 'max:50', Rule::unique('kelas', 'nama_kelas')->ignore($kelas?->id)],
            'tingkat' => ['required', Rule::in([10, 11, 12])],
            'wali_kelas_id' => [
                'nullable',
                'exists:guru,id',
                // satu guru hanya boleh menjadi wali di satu kelas
                Rule::unique('kelas', 'wali_kelas_id')->ignore($kelas?->id),
            ],
        ], $this->pesan() + [
            'wali_kelas_id.unique' => 'Guru ini sudah menjadi wali kelas di kelas lain.',
        ], [
            'nama_kelas' => 'Nama kelas',
            'tingkat' => 'Tingkat',
            'wali_kelas_id' => 'Wali kelas',
        ]);
    }
}
