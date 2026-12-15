<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\PesanValidasi;
use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Paket B – CRUD guru. Setiap guru otomatis punya akun login role "guru" (FR-05). */
class GuruController extends Controller
{
    use PesanValidasi;

    public function index(Request $request): View
    {
        $guru = Guru::with('user')
            ->withCount('pengajaran')
            ->when($request->q, function ($q, $cari) {
                $q->where(fn ($w) => $w->where('nama', 'like', "%{$cari}%")
                    ->orWhere('nip', 'like', "%{$cari}%"));
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.guru.index', compact('guru'));
    }

    public function create(): View
    {
        return view('admin.guru.create', ['guru' => new Guru()]);
    }

    /**
     * Simpan guru baru sekaligus akun login-nya dalam satu transaksi.
     * Password awal = NIP (di-hash otomatis oleh cast "hashed" di model User).
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => $data['nip'],
                'role' => 'guru',
            ]);

            $user->guru()->create(collect($data)->except('email')->all());
        });

        return redirect()->route('admin.guru.index')
            ->with('success', "Guru {$data['nama']} berhasil ditambahkan. Password awal akun = NIP ({$data['nip']}).");
    }

    public function edit(Guru $guru): View
    {
        $guru->load('user');

        return view('admin.guru.edit', compact('guru'));
    }

    /** Nama dan email akun ikut diperbarui. Password tidak diubah di sini. */
    public function update(Request $request, Guru $guru): RedirectResponse
    {
        $data = $this->validasi($request, $guru);

        DB::transaction(function () use ($guru, $data) {
            $guru->update(collect($data)->except('email')->all());
            $guru->user->update(['name' => $data['nama'], 'email' => $data['email']]);
        });

        return redirect()->route('admin.guru.index')
            ->with('success', "Data guru {$data['nama']} berhasil diperbarui.");
    }

    public function destroy(Guru $guru): RedirectResponse
    {
        if ($guru->pengajaran()->exists() || $guru->kelasWali()->exists()) {
            return back()->with('error', "Guru {$guru->nama} tidak bisa dihapus karena masih mengajar atau menjadi wali kelas.");
        }

        // Menghapus user ikut menghapus baris guru (foreign key cascadeOnDelete).
        DB::transaction(fn () => $guru->user->delete());

        return redirect()->route('admin.guru.index')
            ->with('success', "Guru {$guru->nama} beserta akunnya berhasil dihapus.");
    }

    private function validasi(Request $request, ?Guru $guru = null): array
    {
        return $request->validate([
            'nip' => ['required', 'digits_between:8,18', Rule::unique('guru', 'nip')->ignore($guru?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($guru?->user_id)],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'no_hp' => ['nullable', 'regex:/^(\+62|0)[0-9]{8,13}$/'],
            'alamat' => ['nullable', 'string', 'max:255'],
        ], $this->pesan(), [
            'nip' => 'NIP',
            'nama' => 'Nama',
            'email' => 'Email',
            'jenis_kelamin' => 'Jenis kelamin',
            'no_hp' => 'No. HP',
            'alamat' => 'Alamat',
        ]);
    }
}
