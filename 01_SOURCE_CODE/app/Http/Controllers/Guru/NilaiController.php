<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\Pengajaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NilaiController extends Controller
{
    /** Daftar pengajaran milik guru yang login, dengan progres pengisian nilai. */
    public function index(Request $request): View
    {
        $pengajaran = $request->user()->guru->pengajaran()
            ->with(['kelas' => fn ($q) => $q->withCount('siswa'), 'mapel'])
            ->withCount('nilai')
            ->urut()
            ->get();

        return view('guru.nilai.index', compact('pengajaran'));
    }

    /** Form input nilai massal untuk satu pengajaran. */
    public function edit(Pengajaran $pengajaran): View
    {
        Gate::authorize('kelola-nilai', $pengajaran);

        $pengajaran->load('kelas', 'mapel');
        $siswa = $pengajaran->siswaDenganNilai();

        return view('guru.nilai.edit', compact('pengajaran', 'siswa'));
    }

    /**
     * Simpan nilai massal. Baris dengan ketiga kolom kosong berarti "tanpa nilai"
     * (nilai lama dihapus); baris yang terisi sebagian ditolak validasi.
     */
    public function update(Request $request, Pengajaran $pengajaran): RedirectResponse
    {
        Gate::authorize('kelola-nilai', $pengajaran);

        $komponen = ['tugas' => 'nilai tugas', 'uts' => 'nilai UTS', 'uas' => 'nilai UAS'];
        $rules = ['nilai' => ['required', 'array']];
        $attributes = [];
        foreach ($komponen as $field => $nama) {
            $lain = collect($komponen)->keys()->reject(fn ($k) => $k === $field)->map(fn ($k) => "nilai.*.$k")->implode(',');
            $rules["nilai.*.$field"] = ['nullable', "required_with:$lain", 'numeric', 'between:0,100'];
            $attributes["nilai.*.$field"] = $nama;
        }

        $data = $request->validate($rules, [
            'required_with' => ':attribute wajib diisi bila kolom lain pada baris yang sama diisi.',
            'between' => ':attribute harus di antara 0 dan 100.',
            'numeric' => ':attribute harus berupa angka.',
        ], $attributes)['nilai'];

        $siswaKelas = $pengajaran->kelas->siswa()->pluck('id')->all();
        $asing = array_diff(array_keys($data), $siswaKelas);
        if ($asing !== []) {
            throw ValidationException::withMessages(['nilai' => 'Terdapat siswa yang bukan anggota kelas ini.']);
        }

        $disimpan = 0;
        DB::transaction(function () use ($data, $pengajaran, &$disimpan) {
            foreach ($data as $siswaId => $baris) {
                $kunci = ['siswa_id' => $siswaId, 'pengajaran_id' => $pengajaran->id];

                if (($baris['tugas'] ?? null) === null) {
                    Nilai::where($kunci)->delete();
                    continue;
                }

                Nilai::updateOrCreate($kunci, [
                    'nilai_tugas' => $baris['tugas'],
                    'nilai_uts' => $baris['uts'],
                    'nilai_uas' => $baris['uas'],
                ]);
                $disimpan++;
            }
        });

        return redirect()->route('guru.nilai.edit', $pengajaran)
            ->with('success', "Nilai berhasil disimpan untuk $disimpan siswa.");
    }
}
