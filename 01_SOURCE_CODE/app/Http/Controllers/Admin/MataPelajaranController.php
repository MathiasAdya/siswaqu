<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\PesanValidasi;
use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Paket B – CRUD mata pelajaran dan KKM (FR-04). */
class MataPelajaranController extends Controller
{
    use PesanValidasi;

    public function index(Request $request): View
    {
        $mapel = MataPelajaran::withCount('pengajaran')
            ->when($request->q, function ($q, $cari) {
                $q->where(fn ($w) => $w->where('nama_mapel', 'like', "%{$cari}%")
                    ->orWhere('kode_mapel', 'like', "%{$cari}%"));
            })
            ->orderBy('kode_mapel')
            ->paginate(10)
            ->withQueryString();

        return view('admin.mapel.index', compact('mapel'));
    }

    public function create(): View
    {
        return view('admin.mapel.create', ['mapel' => new MataPelajaran(['kkm' => 75])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $mapel = MataPelajaran::create($this->validasi($request));

        return redirect()->route('admin.mapel.index')
            ->with('success', "Mata pelajaran {$mapel->nama_mapel} berhasil ditambahkan.");
    }

    public function edit(MataPelajaran $mapel): View
    {
        return view('admin.mapel.edit', compact('mapel'));
    }

    public function update(Request $request, MataPelajaran $mapel): RedirectResponse
    {
        $mapel->update($this->validasi($request, $mapel));

        return redirect()->route('admin.mapel.index')
            ->with('success', "Mata pelajaran {$mapel->nama_mapel} berhasil diperbarui.");
    }

    public function destroy(MataPelajaran $mapel): RedirectResponse
    {
        if ($mapel->pengajaran()->exists()) {
            return back()->with('error', "Mata pelajaran {$mapel->nama_mapel} tidak bisa dihapus karena masih dipakai di data pengajaran.");
        }

        $mapel->delete();

        return redirect()->route('admin.mapel.index')
            ->with('success', "Mata pelajaran {$mapel->nama_mapel} berhasil dihapus.");
    }

    private function validasi(Request $request, ?MataPelajaran $mapel = null): array
    {
        // kode mapel selalu disimpan huruf besar, mis. "mtk" -> "MTK"
        $request->merge(['kode_mapel' => strtoupper(trim((string) $request->kode_mapel))]);

        return $request->validate([
            'kode_mapel' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9\-]+$/', Rule::unique('mata_pelajaran', 'kode_mapel')->ignore($mapel?->id)],
            'nama_mapel' => ['required', 'string', 'max:100'],
            'kkm' => ['required', 'integer', 'between:0,100'],
        ], $this->pesan(), [
            'kode_mapel' => 'Kode mapel',
            'nama_mapel' => 'Nama mapel',
            'kkm' => 'KKM',
        ]);
    }
}
