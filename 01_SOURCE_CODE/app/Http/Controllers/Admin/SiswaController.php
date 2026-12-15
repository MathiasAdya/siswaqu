<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\PesanValidasi;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Paket B – CRUD siswa dengan pencarian, filter kelas, dan pagination (FR-06). */
class SiswaController extends Controller
{
    use PesanValidasi;

    public function index(Request $request): View
    {
        $siswa = Siswa::with(['kelas', 'user'])
            ->when($request->q, function ($q, $cari) {
                $q->where(fn ($w) => $w->where('nama', 'like', "%{$cari}%")
                    ->orWhere('nis', 'like', "%{$cari}%"));
            })
            ->when($request->kelas_id, fn ($q, $id) => $q->where('kelas_id', $id))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.siswa.index', [
            'siswa' => $siswa,
            'daftarKelas' => $this->daftarKelas(),
        ]);
    }

    public function create(): View
    {
        return view('admin.siswa.create', [
            'siswa' => new Siswa(),
            'daftarKelas' => $this->daftarKelas(),
        ]);
    }

    /**
     * Simpan siswa baru sekaligus akun login-nya dalam satu transaksi.
     * Password awal = NIS (di-hash otomatis oleh cast "hashed" di model User).
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => $data['nis'],
                'role' => 'siswa',
            ]);

            $user->siswa()->create(collect($data)->except('email')->all());
        });

        return redirect()->route('admin.siswa.index')
            ->with('success', "Siswa {$data['nama']} berhasil ditambahkan. Password awal akun = NIS ({$data['nis']}).");
    }

    public function edit(Siswa $siswa): View
    {
        $siswa->load('user');

        return view('admin.siswa.edit', [
            'siswa' => $siswa,
            'daftarKelas' => $this->daftarKelas(),
        ]);
    }

    /** Nama dan email akun ikut diperbarui. Password tidak diubah di sini. */
    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $data = $this->validasi($request, $siswa);

        DB::transaction(function () use ($siswa, $data) {
            $siswa->update(collect($data)->except('email')->all());
            $siswa->user->update(['name' => $data['nama'], 'email' => $data['email']]);
        });

        return redirect()->route('admin.siswa.index')
            ->with('success', "Data siswa {$data['nama']} berhasil diperbarui.");
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        // Nilai akan ikut terhapus (cascade), jadi siswa yang sudah dinilai dilindungi.
        if ($siswa->nilai()->exists()) {
            return back()->with('error', "Siswa {$siswa->nama} tidak bisa dihapus karena sudah memiliki data nilai.");
        }

        // Menghapus user ikut menghapus baris siswa (foreign key cascadeOnDelete).
        DB::transaction(fn () => $siswa->user->delete());

        return redirect()->route('admin.siswa.index')
            ->with('success', "Siswa {$siswa->nama} beserta akunnya berhasil dihapus.");
    }

    private function daftarKelas()
    {
        return Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
    }

    private function validasi(Request $request, ?Siswa $siswa = null): array
    {
        return $request->validate([
            'nis' => ['required', 'digits_between:4,20', Rule::unique('siswa', 'nis')->ignore($siswa?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($siswa?->user_id)],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'alamat' => ['nullable', 'string', 'max:255'],
        ], $this->pesan(), [
            'nis' => 'NIS',
            'nama' => 'Nama',
            'email' => 'Email',
            'kelas_id' => 'Kelas',
            'jenis_kelamin' => 'Jenis kelamin',
            'tanggal_lahir' => 'Tanggal lahir',
            'alamat' => 'Alamat',
        ]);
    }
}
