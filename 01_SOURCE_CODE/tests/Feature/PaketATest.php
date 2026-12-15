<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Pengujian black-box Paket A (fondasi: autentikasi, otorisasi, kelola akun, seeder).
 * Nomor kasus melanjutkan PaketCTest (BB-01–BB-30) dan PaketBTest (BB-31–BB-52).
 */
class PaketATest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function admin(): User
    {
        return $this->user('admin@siswaqu.test');
    }

    // ---------- Autentikasi (FR-01) ----------

    public function test_bb53_login_tiap_role_diarahkan_ke_dashboard_masing_masing(): void
    {
        foreach (['admin', 'guru', 'siswa'] as $role) {
            $this->post('/login', ['email' => "{$role}@siswaqu.test", 'password' => 'password'])
                ->assertRedirect(route("{$role}.dashboard"));
            $this->assertAuthenticatedAs($this->user("{$role}@siswaqu.test"));
            $this->post('/logout');
        }
    }

    public function test_bb54_login_dengan_password_salah_ditolak(): void
    {
        $this->from('/login')->post('/login', ['email' => 'admin@siswaqu.test', 'password' => 'salah123'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        $this->assertGuest();
    }

    public function test_bb55_login_dengan_isian_kosong_ditolak(): void
    {
        $this->from('/login')->post('/login', ['email' => '', 'password' => ''])
            ->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_bb56_tamu_membuka_halaman_terproteksi_diarahkan_ke_login(): void
    {
        foreach (['/admin/dashboard', '/admin/users', '/guru/nilai', '/siswa/nilai', '/profil/password'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_bb57_logout_mengakhiri_sesi_dan_menampilkan_pesan(): void
    {
        $this->actingAs($this->admin())->post('/logout')
            ->assertRedirect('/login')
            ->assertSessionHas('success', 'Anda berhasil logout.');
        $this->assertGuest();
    }

    public function test_bb58_user_yang_sudah_login_tidak_bisa_membuka_halaman_login(): void
    {
        $this->actingAs($this->user('guru@siswaqu.test'))->get('/login')->assertRedirect(route('guru.dashboard'));
    }

    public function test_bb59_login_dibatasi_10_percobaan_per_menit(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/login', ['email' => 'admin@siswaqu.test', 'password' => 'salah']);
        }
        $this->post('/login', ['email' => 'admin@siswaqu.test', 'password' => 'password'])->assertStatus(429);
    }

    // ---------- Ganti password ----------

    public function test_bb60_ganti_password_berhasil_dan_tersimpan_sebagai_hash(): void
    {
        $siswa = $this->user('siswa@siswaqu.test');

        $this->actingAs($siswa)->get('/profil/password')->assertOk()->assertSee('Ganti password');
        $this->actingAs($siswa)->put('/profil/password', [
            'current_password' => 'password', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertSessionHas('success');

        $siswa->refresh();
        $this->assertNotSame('rahasia123', $siswa->password);
        $this->assertTrue(Hash::check('rahasia123', $siswa->password));
    }

    public function test_bb61_ganti_password_dengan_password_lama_salah_ditolak(): void
    {
        $this->actingAs($this->user('guru@siswaqu.test'))->from('/profil/password')->put('/profil/password', [
            'current_password' => 'keliru', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('current_password');
    }

    public function test_bb62_password_baru_kurang_8_karakter_atau_tidak_sama_ditolak(): void
    {
        $this->actingAs($this->admin())->from('/profil/password')->put('/profil/password', [
            'current_password' => 'password', 'password' => 'abc', 'password_confirmation' => 'xyz',
        ])->assertSessionHasErrors('password');
    }

    // ---------- Otorisasi role (FR-02) ----------

    public function test_bb63_akses_lintas_role_ditolak_403(): void
    {
        $this->actingAs($this->user('guru@siswaqu.test'))->get('/admin/users')->assertForbidden();
        $this->actingAs($this->user('siswa@siswaqu.test'))->get('/guru/nilai')->assertForbidden();
        $this->actingAs($this->user('siswa@siswaqu.test'))->get('/admin/users/create')
            ->assertForbidden()->assertSee('Akses ditolak');
    }

    public function test_bb64_url_tidak_dikenal_menampilkan_halaman_404(): void
    {
        $this->actingAs($this->admin())->get('/halaman-yang-tidak-ada')
            ->assertNotFound()->assertSee('Halaman tidak ditemukan');
    }

    // ---------- Kelola akun user (admin) ----------

    public function test_bb65_admin_melihat_daftar_akun_dengan_cari_dan_filter_role(): void
    {
        $this->actingAs($this->admin());

        $this->get('/admin/users')->assertOk()->assertSee('Akun user')->assertSee('admin@siswaqu.test');
        $this->get('/admin/users?role=guru')->assertOk()
            ->assertSee('guru@siswaqu.test')->assertDontSee('siswa@siswaqu.test');
        $this->get('/admin/users?q=Rina')->assertOk()
            ->assertSee('siswa@siswaqu.test')->assertDontSee('guru@siswaqu.test');
    }

    public function test_bb66_admin_menambah_akun_admin_baru_dan_email_duplikat_ditolak(): void
    {
        $this->actingAs($this->admin())->post('/admin/users', [
            'name' => 'Operator TU', 'email' => 'tu@siswaqu.test', 'password' => 'operator123', 'password_confirmation' => 'operator123',
        ])->assertRedirect('/admin/users');
        $this->assertDatabaseHas('users', ['email' => 'tu@siswaqu.test', 'role' => 'admin']);

        $this->actingAs($this->admin())->from('/admin/users/create')->post('/admin/users', [
            'name' => 'Ganda', 'email' => 'guru@siswaqu.test', 'password' => 'operator123', 'password_confirmation' => 'operator123',
        ])->assertSessionHasErrors(['email' => 'Email sudah dipakai, gunakan yang lain.']);
    }

    public function test_bb67_edit_akun_guru_ikut_mengubah_nama_di_data_guru(): void
    {
        $guru = $this->user('guru@siswaqu.test');

        $this->actingAs($this->admin())->put("/admin/users/{$guru->id}", [
            'name' => 'Budi Santoso, M.Pd.', 'email' => 'budi@siswaqu.test',
        ])->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', ['id' => $guru->id, 'email' => 'budi@siswaqu.test', 'role' => 'guru']);
        $this->assertSame('Budi Santoso, M.Pd.', Guru::where('user_id', $guru->id)->value('nama'));
    }

    public function test_bb68_reset_password_guru_ke_password_awal_nip(): void
    {
        $guru = $this->user('guru@siswaqu.test');

        $this->actingAs($this->admin())->put("/admin/users/{$guru->id}/password", ['mode' => 'default'])
            ->assertRedirect("/admin/users/{$guru->id}/edit")
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check($guru->guru->nip, $guru->fresh()->password));
    }

    public function test_bb69_reset_password_manual_dengan_konfirmasi(): void
    {
        $siswa = $this->user('siswa@siswaqu.test');

        $this->actingAs($this->admin())->from("/admin/users/{$siswa->id}/edit")->put("/admin/users/{$siswa->id}/password", [
            'mode' => 'manual', 'password' => 'baru12345', 'password_confirmation' => 'beda12345',
        ])->assertSessionHasErrors('password');

        $this->actingAs($this->admin())->put("/admin/users/{$siswa->id}/password", [
            'mode' => 'manual', 'password' => 'baru12345', 'password_confirmation' => 'baru12345',
        ])->assertSessionHas('success');
        $this->assertTrue(Hash::check('baru12345', $siswa->fresh()->password));
    }

    public function test_bb70_hapus_akun_dibatasi_dengan_pesan(): void
    {
        $admin = $this->admin();
        $guru = $this->user('guru@siswaqu.test');

        $this->actingAs($admin)->delete("/admin/users/{$guru->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $guru->id]);

        $this->actingAs($admin)->delete("/admin/users/{$admin->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $lain = User::create(['name' => 'Admin Dua', 'email' => 'admin2@siswaqu.test', 'password' => 'password', 'role' => 'admin']);
        $this->actingAs($admin)->delete("/admin/users/{$lain->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $lain->id]);
    }

    // ---------- Seeder ----------

    public function test_bb71_seeder_menyediakan_akun_demo_dan_data_minimal(): void
    {
        foreach (['admin', 'guru', 'siswa'] as $role) {
            $this->assertTrue(Hash::check('password', $this->user("{$role}@siswaqu.test")->password));
        }
        $this->assertSame(1, User::where('role', 'admin')->count());
        $this->assertGreaterThanOrEqual(4, Guru::count());
        $this->assertGreaterThanOrEqual(3, Kelas::count());
        $this->assertGreaterThanOrEqual(5, MataPelajaran::count());
        $this->assertGreaterThanOrEqual(30, Siswa::count());
        $this->assertSame(Siswa::count(), User::where('role', 'siswa')->count());
    }
}
