<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pengajaran;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian black-box Paket B (data master admin).
 * Nomor kasus melanjutkan PaketCTest (BB-01 s.d. BB-30) agar bisa langsung dipakai di tabel BAB V.
 */
class PaketBTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function admin(): User
    {
        return User::where('email', 'admin@siswaqu.test')->firstOrFail();
    }

    private function kelas(string $nama): Kelas
    {
        return Kelas::where('nama_kelas', $nama)->firstOrFail();
    }

    private function guruDemo(): Guru
    {
        return User::where('email', 'guru@siswaqu.test')->firstOrFail()->guru;
    }

    private function dataGuru(array $ubah = []): array
    {
        return array_merge([
            'nip' => '199501012020011099', 'nama' => 'Rahmat Hidayat, S.Pd.', 'email' => 'rahmat@siswaqu.test',
            'jenis_kelamin' => 'L', 'no_hp' => '081234567890', 'alamat' => 'Surabaya',
        ], $ubah);
    }

    private function dataSiswa(array $ubah = []): array
    {
        return array_merge([
            'nis' => '20260099', 'nama' => 'Nadia Putri', 'email' => 'nadia@siswaqu.test',
            'kelas_id' => $this->kelas('X IPA 1')->id, 'jenis_kelamin' => 'P',
            'tanggal_lahir' => '2010-05-17', 'alamat' => 'Surabaya',
        ], $ubah);
    }

    // ---------- Akses ----------

    public function test_bb31_admin_dapat_membuka_semua_halaman_data_master(): void
    {
        $this->actingAs($this->admin());

        foreach (['kelas', 'mapel', 'guru', 'siswa', 'pengajaran'] as $menu) {
            $this->get("/admin/$menu")->assertOk();
            $this->get("/admin/$menu/create")->assertOk();
        }
    }

    public function test_bb32_guru_dan_siswa_ditolak_mengakses_data_master(): void
    {
        foreach (['guru@siswaqu.test', 'siswa@siswaqu.test'] as $email) {
            $user = User::where('email', $email)->firstOrFail();
            $this->actingAs($user)->get('/admin/siswa')->assertForbidden();
            $this->actingAs($user)->post('/admin/kelas', ['nama_kelas' => 'X IPA 9', 'tingkat' => 10])->assertForbidden();
        }
        $this->assertDatabaseMissing('kelas', ['nama_kelas' => 'X IPA 9']);
    }

    // ---------- Kelas ----------

    public function test_bb33_tambah_kelas_valid_tersimpan(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/kelas', ['nama_kelas' => 'X IPA 2', 'tingkat' => 10, 'wali_kelas_id' => ''])
            ->assertRedirect(route('admin.kelas.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('kelas', ['nama_kelas' => 'X IPA 2', 'tingkat' => 10, 'wali_kelas_id' => null]);
    }

    public function test_bb34_tambah_kelas_nama_duplikat_dan_tingkat_salah_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/kelas', ['nama_kelas' => 'X IPA 1', 'tingkat' => 13])
            ->assertSessionHasErrors(['nama_kelas', 'tingkat']);
    }

    public function test_bb35_guru_yang_sudah_menjadi_wali_tidak_bisa_jadi_wali_kelas_lain(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/kelas', ['nama_kelas' => 'X IPA 2', 'tingkat' => 10, 'wali_kelas_id' => $this->guruDemo()->id])
            ->assertSessionHasErrors(['wali_kelas_id' => 'Guru ini sudah menjadi wali kelas di kelas lain.']);
    }

    public function test_bb36_hapus_kelas_yang_masih_memiliki_siswa_ditolak(): void
    {
        $kelas = $this->kelas('X IPA 1');

        $this->actingAs($this->admin())->delete("/admin/kelas/{$kelas->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('kelas', ['id' => $kelas->id]);
    }

    public function test_bb37_edit_dan_hapus_kelas_kosong_berhasil(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'X IPA 2', 'tingkat' => 10]);
        $this->actingAs($this->admin());

        $this->put("/admin/kelas/{$kelas->id}", ['nama_kelas' => 'X IPA 3', 'tingkat' => 10])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('kelas', ['id' => $kelas->id, 'nama_kelas' => 'X IPA 3']);

        $this->delete("/admin/kelas/{$kelas->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('kelas', ['id' => $kelas->id]);
    }

    // ---------- Mata pelajaran ----------

    public function test_bb38_tambah_mapel_kode_disimpan_huruf_besar(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/mapel', ['kode_mapel' => 'kim', 'nama_mapel' => 'Kimia', 'kkm' => 70])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('mata_pelajaran', ['kode_mapel' => 'KIM', 'nama_mapel' => 'Kimia', 'kkm' => 70]);
    }

    public function test_bb39_mapel_kode_duplikat_dan_kkm_di_luar_rentang_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/mapel', ['kode_mapel' => 'MTK', 'nama_mapel' => 'Matematika Lanjut', 'kkm' => 120])
            ->assertSessionHasErrors(['kode_mapel', 'kkm']);
    }

    public function test_bb40_hapus_mapel_yang_dipakai_pengajaran_ditolak(): void
    {
        $mapel = MataPelajaran::where('kode_mapel', 'MTK')->firstOrFail();

        $this->actingAs($this->admin())->delete("/admin/mapel/{$mapel->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('mata_pelajaran', ['id' => $mapel->id]);
    }

    // ---------- Guru ----------

    public function test_bb41_tambah_guru_membuat_akun_yang_bisa_login_dengan_nip(): void
    {
        $this->actingAs($this->admin())->post('/admin/guru', $this->dataGuru())->assertSessionHasNoErrors();

        $user = User::where('email', 'rahmat@siswaqu.test')->firstOrFail();
        $this->assertSame('guru', $user->role);
        $this->assertDatabaseHas('guru', ['user_id' => $user->id, 'nip' => '199501012020011099']);

        auth()->logout();
        $this->post('/login', ['email' => 'rahmat@siswaqu.test', 'password' => '199501012020011099'])
            ->assertRedirect(route('guru.dashboard'));
    }

    public function test_bb42_tambah_guru_nip_dan_email_duplikat_ditolak(): void
    {
        $guru = $this->guruDemo();

        $this->actingAs($this->admin())
            ->post('/admin/guru', $this->dataGuru(['nip' => $guru->nip, 'email' => 'guru@siswaqu.test', 'no_hp' => '12345']))
            ->assertSessionHasErrors(['nip', 'email', 'no_hp']);
        $this->assertDatabaseMissing('guru', ['nama' => 'Rahmat Hidayat, S.Pd.']);
    }

    public function test_bb43_edit_guru_ikut_memperbarui_nama_dan_email_akun(): void
    {
        $guru = $this->guruDemo();

        $this->actingAs($this->admin())
            ->put("/admin/guru/{$guru->id}", $this->dataGuru(['nip' => $guru->nip, 'nama' => 'Budi Santoso, M.Pd.', 'email' => 'budi@siswaqu.test']))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', ['id' => $guru->user_id, 'name' => 'Budi Santoso, M.Pd.', 'email' => 'budi@siswaqu.test']);
    }

    public function test_bb44_hapus_guru_yang_mengajar_ditolak_guru_baru_terhapus_bersama_akun(): void
    {
        $this->actingAs($this->admin());
        $this->delete('/admin/guru/'.$this->guruDemo()->id)->assertSessionHas('error');

        $this->post('/admin/guru', $this->dataGuru());
        $baru = Guru::where('nip', '199501012020011099')->firstOrFail();

        $this->delete("/admin/guru/{$baru->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('guru', ['id' => $baru->id]);
        $this->assertDatabaseMissing('users', ['id' => $baru->user_id]);
    }

    // ---------- Siswa ----------

    public function test_bb45_tambah_siswa_membuat_akun_yang_bisa_login_dengan_nis(): void
    {
        $this->actingAs($this->admin())->post('/admin/siswa', $this->dataSiswa())->assertSessionHasNoErrors();

        $user = User::where('email', 'nadia@siswaqu.test')->firstOrFail();
        $this->assertSame('siswa', $user->role);
        $this->assertDatabaseHas('siswa', ['user_id' => $user->id, 'nis' => '20260099']);

        auth()->logout();
        $this->post('/login', ['email' => 'nadia@siswaqu.test', 'password' => '20260099'])
            ->assertRedirect(route('siswa.dashboard'));
    }

    public function test_bb46_tambah_siswa_data_wajib_kosong_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/siswa', ['nis' => '', 'nama' => '', 'email' => 'bukan-email', 'kelas_id' => 999, 'jenis_kelamin' => 'X'])
            ->assertSessionHasErrors(['nis', 'nama', 'email', 'kelas_id', 'jenis_kelamin']);
    }

    public function test_bb47_cari_dan_filter_siswa_per_kelas(): void
    {
        $siswaDemo = Siswa::where('nama', 'Rina Aprilia')->firstOrFail();
        $this->actingAs($this->admin());

        $this->get('/admin/siswa?q=Rina+Aprilia')->assertOk()->assertSee('Rina Aprilia');

        $this->get('/admin/siswa?kelas_id='.$this->kelas('XII IPS 1')->id)
            ->assertOk()
            ->assertSee('10 siswa ditemukan')
            ->assertDontSee($siswaDemo->nis);
    }

    public function test_bb48_hapus_siswa_yang_sudah_dinilai_ditolak_siswa_baru_terhapus_bersama_akun(): void
    {
        $this->actingAs($this->admin());
        $siswaDemo = Siswa::where('nama', 'Rina Aprilia')->firstOrFail();
        $this->delete("/admin/siswa/{$siswaDemo->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('siswa', ['id' => $siswaDemo->id]);

        $this->post('/admin/siswa', $this->dataSiswa());
        $baru = Siswa::where('nis', '20260099')->firstOrFail();

        $this->delete("/admin/siswa/{$baru->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('siswa', ['id' => $baru->id]);
        $this->assertDatabaseMissing('users', ['id' => $baru->user_id]);
    }

    // ---------- Pengajaran ----------

    public function test_bb49_tambah_pengajaran_valid_dan_guru_bisa_input_nilainya(): void
    {
        $mapel = MataPelajaran::create(['kode_mapel' => 'KIM', 'nama_mapel' => 'Kimia', 'kkm' => 70]);
        $guru = $this->guruDemo();

        $this->actingAs($this->admin())->post('/admin/pengajaran', [
            'guru_id' => $guru->id, 'kelas_id' => $this->kelas('X IPA 1')->id, 'mapel_id' => $mapel->id,
            'tahun_ajaran' => '2026/2027', 'semester' => 'ganjil',
        ])->assertSessionHasNoErrors();

        $p = Pengajaran::where('mapel_id', $mapel->id)->firstOrFail();
        $this->actingAs($guru->user)->get(route('guru.nilai.edit', $p))->assertOk()->assertSee('Kimia');
    }

    public function test_bb50_pengajaran_ganda_dan_format_tahun_ajaran_salah_ditolak(): void
    {
        $ada = Pengajaran::where('tahun_ajaran', '2026/2027')->firstOrFail();
        $this->actingAs($this->admin());

        $this->post('/admin/pengajaran', [
            'guru_id' => $ada->guru_id, 'kelas_id' => $ada->kelas_id, 'mapel_id' => $ada->mapel_id,
            'tahun_ajaran' => '2026/2027', 'semester' => 'ganjil',
        ])->assertSessionHasErrors(['mapel_id']);

        $this->post('/admin/pengajaran', [
            'guru_id' => $ada->guru_id, 'kelas_id' => $ada->kelas_id, 'mapel_id' => $ada->mapel_id,
            'tahun_ajaran' => '2026-27', 'semester' => 'pendek',
        ])->assertSessionHasErrors(['tahun_ajaran', 'semester']);
    }

    public function test_bb51_kelas_pengajaran_yang_sudah_ada_nilai_tidak_bisa_diganti(): void
    {
        $p = Pengajaran::has('nilai')->firstOrFail();
        $kelasBaru = Kelas::create(['nama_kelas' => 'X IPA 2', 'tingkat' => 10]);

        $this->actingAs($this->admin())->put("/admin/pengajaran/{$p->id}", [
            'guru_id' => $p->guru_id, 'kelas_id' => $kelasBaru->id, 'mapel_id' => $p->mapel_id,
            'tahun_ajaran' => $p->tahun_ajaran, 'semester' => $p->semester,
        ])->assertSessionHasErrors(['kelas_id']);

        $this->assertDatabaseHas('pengajaran', ['id' => $p->id, 'kelas_id' => $p->kelas_id]);
    }

    public function test_bb52_hapus_pengajaran_bernilai_ditolak_yang_kosong_berhasil(): void
    {
        $this->actingAs($this->admin());

        $bernilai = Pengajaran::has('nilai')->firstOrFail();
        $this->delete("/admin/pengajaran/{$bernilai->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('pengajaran', ['id' => $bernilai->id]);

        // Seeder sengaja mengosongkan SEJ XII IPS 1 periode 2026/2027 ganjil.
        $kosong = Pengajaran::doesntHave('nilai')->firstOrFail();
        $this->delete("/admin/pengajaran/{$kosong->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('pengajaran', ['id' => $kosong->id]);
    }
}
