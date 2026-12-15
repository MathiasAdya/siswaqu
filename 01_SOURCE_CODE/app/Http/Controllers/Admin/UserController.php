<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\PesanValidasi;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Paket A – Kelola akun user (admin).
 * Akun guru/siswa dibuat otomatis lewat CRUD Guru/Siswa (Paket B), jadi di sini
 * admin hanya membuat akun admin baru, mengubah nama/email, dan me-reset password.
 */
class UserController extends Controller
{
    use PesanValidasi;

    private const ATRIBUT = ['name' => 'Nama', 'email' => 'Email', 'password' => 'Password', 'mode' => 'Jenis reset'];

    public function index(Request $request): View
    {
        $users = User::with(['guru:id,user_id,nip', 'siswa:id,user_id,nis,kelas_id', 'siswa.kelas:id,nama_kelas'])
            ->when($request->q, fn ($q, $cari) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$cari}%")
                ->orWhere('email', 'like', "%{$cari}%")))
            ->when(in_array($request->role, ['admin', 'guru', 'siswa'], true), fn ($q) => $q->where('role', $request->role))
            ->orderByRaw("FIELD(role, 'admin', 'guru', 'siswa')")
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $jumlah = User::selectRaw('role, COUNT(*) as total')->groupBy('role')->pluck('total', 'role');

        return view('admin.users.index', compact('users', 'jumlah'));
    }

    public function create(): View
    {
        return view('admin.users.create', ['user' => new User(['role' => 'admin'])]);
    }

    /** Hanya akun admin yang dibuat dari sini. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], $this->pesanPassword(), self::ATRIBUT);

        User::create($data + ['role' => 'admin']);

        return redirect()->route('admin.users.index')->with('success', "Akun admin {$data['name']} berhasil dibuat.");
    }

    public function edit(User $user): View
    {
        $user->load('guru', 'siswa.kelas');

        return view('admin.users.edit', compact('user'));
    }

    /** Role tidak bisa diubah supaya relasi ke tabel guru/siswa tetap konsisten. */
    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
        ], $this->pesan(), self::ATRIBUT);

        $user->update($data);
        // Nama di profil guru/siswa ikut diperbarui supaya tidak berbeda dengan nama akun.
        $user->guru?->update(['nama' => $data['name']]);
        $user->siswa?->update(['nama' => $data['name']]);

        return redirect()->route('admin.users.index')->with('success', "Akun {$data['name']} berhasil diperbarui.");
    }

    /**
     * Reset password.
     * mode=default → kembali ke password awal (guru: NIP, siswa: NIS, admin: "password").
     * mode=manual  → admin mengetik password baru.
     */
    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'mode' => ['required', Rule::in(['default', 'manual'])],
            'password' => ['exclude_unless:mode,manual', 'required', 'confirmed', Password::min(8)],
        ], $this->pesanPassword(), self::ATRIBUT);

        if ($request->mode === 'manual') {
            $baru = $request->password;
            $info = 'password baru yang Anda tentukan';
        } else {
            $baru = $this->passwordAwal($user);
            $info = 'password awal ('.$this->keteranganPasswordAwal($user).')';
        }

        $user->update(['password' => $baru]);

        return redirect()->route('admin.users.edit', $user)
            ->with('success', "Password {$user->name} berhasil di-reset ke {$info}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->role !== 'admin') {
            $menu = $user->role === 'guru' ? 'Guru' : 'Siswa';

            return back()->with('error', "Akun {$user->role} dihapus lewat menu {$menu}, supaya datanya ikut terhapus.");
        }
        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak bisa menghapus akun yang sedang dipakai.');
        }
        if (User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu akun admin.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', "Akun admin {$user->name} berhasil dihapus.");
    }

    private function pesanPassword(): array
    {
        return [
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ] + $this->pesan();
    }

    /** Password awal mengikuti aturan Paket B: guru = NIP, siswa = NIS. */
    private function passwordAwal(User $user): string
    {
        return match ($user->role) {
            'guru' => $user->guru?->nip ?? 'password',
            'siswa' => $user->siswa?->nis ?? 'password',
            default => 'password',
        };
    }

    private function keteranganPasswordAwal(User $user): string
    {
        return match ($user->role) {
            'guru' => 'NIP',
            'siswa' => 'NIS',
            default => '"password"',
        };
    }
}
