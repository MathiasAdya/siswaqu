<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Pengajaran;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Pengujian black-box Paket C (nilai, dashboard, laporan).
 * Nama tiap test diawali kode kasus uji (BB-xx) yang dipakai pada tabel BAB V.
 */
class PaketCTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function akun(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function guru(): User
    {
        return $this->akun('guru@siswaqu.test');
    }

    /** Pengajaran MTK X IPA 1 periode terbaru (milik guru demo). */
    private function pengajaranMilikGuru(): Pengajaran
    {
        return Pengajaran::where('guru_id', $this->guru()->guru->id)
            ->where('tahun_ajaran', '2026/2027')
            ->whereHas('mapel', fn ($q) => $q->where('kode_mapel', 'MTK'))
            ->whereHas('kelas', fn ($q) => $q->where('nama_kelas', 'X IPA 1'))
            ->firstOrFail();
    }

    /** Pengajaran BIN X IPA 1 (milik guru lain). */
    private function pengajaranGuruLain(): Pengajaran
    {
        return Pengajaran::where('guru_id', '!=', $this->guru()->guru->id)->where('tahun_ajaran', '2026/2027')->firstOrFail();
    }

    private function isiSemua(Pengajaran $p, array $baris = []): array
    {
        $nilai = [];
        foreach ($p->kelas->siswa as $s) {
            $nilai[$s->id] = $baris[$s->id] ?? ['tugas' => 80, 'uts' => 80, 'uas' => 80];
        }

        return ['nilai' => $nilai];
    }

    public function test_bb01_login_admin_valid_diarahkan_ke_dashboard_admin(): void
    {
        $this->post('/login', ['email' => 'admin@siswaqu.test', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_bb02_login_password_salah_ditolak_dengan_pesan(): void
    {
        $this->from('/login')->post('/login', ['email' => 'guru@siswaqu.test', 'password' => 'salah123'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        $this->assertGuest();
    }

    public function test_bb03_tamu_mengakses_dashboard_diarahkan_ke_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/guru/nilai')->assertRedirect('/login');
    }

    public function test_bb04_dashboard_admin_menampilkan_kartu_jumlah_dan_grafik(): void
    {
        $this->actingAs($this->akun('admin@siswaqu.test'))->get('/admin/dashboard')
            ->assertOk()
            ->assertSeeInOrder(['Jumlah siswa', '30', 'Jumlah guru', '4', 'Jumlah kelas', '3', 'Mata pelajaran', '5'])
            ->assertSee('id="grafikKelas"', false)
            ->assertSee('id="grafikMapel"', false)
            ->assertSee('chart.umd.min.js', false);
    }

    public function test_bb05_rata_rata_grafik_per_kelas_sesuai_database(): void
    {
        $harapan = DB::table('nilai')->join('pengajaran', 'pengajaran.id', '=', 'nilai.pengajaran_id')
            ->join('kelas', 'kelas.id', '=', 'pengajaran.kelas_id')
            ->where('tahun_ajaran', '2026/2027')->where('semester', 'ganjil')->where('nama_kelas', 'XI IPA 1')
            ->avg('nilai_akhir');

        $this->actingAs($this->akun('admin@siswaqu.test'))->get('/admin/dashboard')
            ->assertOk()
            ->assertSee(number_format($harapan, 2));
    }

    public function test_bb06_siswa_mengakses_halaman_admin_ditolak_403(): void
    {
        $this->actingAs($this->akun('siswa@siswaqu.test'))->get('/admin/dashboard')->assertForbidden();
    }

    public function test_bb07_guru_mengakses_laporan_admin_ditolak_403(): void
    {
        $this->actingAs($this->guru())->get('/admin/laporan')->assertForbidden();
    }

    public function test_bb08_siswa_mengakses_input_nilai_ditolak_403(): void
    {
        $this->actingAs($this->akun('siswa@siswaqu.test'))->get('/guru/nilai')->assertForbidden();
    }

    public function test_bb09_daftar_input_nilai_hanya_pengajaran_milik_guru(): void
    {
        $res = $this->actingAs($this->guru())->get('/guru/nilai')->assertOk();
        $res->assertSee('Matematika')->assertSee('Sejarah');
        $res->assertDontSee('Bahasa Inggris')->assertDontSee('Fisika');
    }

    public function test_bb10_guru_membuka_form_nilai_pengajaran_guru_lain_ditolak_403(): void
    {
        $this->actingAs($this->guru())->get('/guru/nilai/'.$this->pengajaranGuruLain()->id)->assertForbidden();
    }

    public function test_bb11_simpan_nilai_valid_nilai_akhir_dihitung_otomatis(): void
    {
        $p = $this->pengajaranMilikGuru();
        $s = $p->kelas->siswa->first();

        $this->actingAs($this->guru())
            ->put("/guru/nilai/$p->id", $this->isiSemua($p, [$s->id => ['tugas' => 80, 'uts' => 70, 'uas' => 90]]))
            ->assertRedirect(route('guru.nilai.edit', $p))
            ->assertSessionHas('success');

        $this->assertSame(81.0, Nilai::where(['siswa_id' => $s->id, 'pengajaran_id' => $p->id])->value('nilai_akhir') + 0.0);
    }

    public function test_bb12_nilai_lebih_dari_100_ditolak(): void
    {
        $p = $this->pengajaranMilikGuru();
        $s = $p->kelas->siswa->first();
        $lama = Nilai::where(['siswa_id' => $s->id, 'pengajaran_id' => $p->id])->value('nilai_uas');

        $this->actingAs($this->guru())
            ->put("/guru/nilai/$p->id", $this->isiSemua($p, [$s->id => ['tugas' => 80, 'uts' => 80, 'uas' => 101]]))
            ->assertSessionHasErrors("nilai.$s->id.uas");
        $this->assertEquals($lama, Nilai::where(['siswa_id' => $s->id, 'pengajaran_id' => $p->id])->value('nilai_uas'));
    }

    public function test_bb13_nilai_negatif_ditolak(): void
    {
        $p = $this->pengajaranMilikGuru();
        $s = $p->kelas->siswa->first();

        $this->actingAs($this->guru())
            ->put("/guru/nilai/$p->id", $this->isiSemua($p, [$s->id => ['tugas' => -5, 'uts' => 80, 'uas' => 80]]))
            ->assertSessionHasErrors("nilai.$s->id.tugas");
    }

    public function test_bb14_nilai_bukan_angka_ditolak(): void
    {
        $p = $this->pengajaranMilikGuru();
        $s = $p->kelas->siswa->first();

        $this->actingAs($this->guru())
            ->put("/guru/nilai/$p->id", $this->isiSemua($p, [$s->id => ['tugas' => 'abc', 'uts' => 80, 'uas' => 80]]))
            ->assertSessionHasErrors("nilai.$s->id.tugas");
    }

    public function test_bb15_baris_terisi_sebagian_ditolak(): void
    {
        $p = $this->pengajaranMilikGuru();
        $s = $p->kelas->siswa->first();

        $this->actingAs($this->guru())
            ->put("/guru/nilai/$p->id", $this->isiSemua($p, [$s->id => ['tugas' => 80, 'uts' => null, 'uas' => null]]))
            ->assertSessionHasErrors(["nilai.$s->id.uts", "nilai.$s->id.uas"]);
    }

    public function test_bb16_batas_0_dan_100_diterima(): void
    {
        $p = $this->pengajaranMilikGuru();
        [$a, $b] = $p->kelas->siswa->take(2)->all();

        $this->actingAs($this->guru())->put("/guru/nilai/$p->id", $this->isiSemua($p, [
            $a->id => ['tugas' => 0, 'uts' => 0, 'uas' => 0],
            $b->id => ['tugas' => 100, 'uts' => 100, 'uas' => 100],
        ]))->assertSessionHasNoErrors();

        $this->assertEquals(0, Nilai::where(['siswa_id' => $a->id, 'pengajaran_id' => $p->id])->value('nilai_akhir'));
        $this->assertEquals(100, Nilai::where(['siswa_id' => $b->id, 'pengajaran_id' => $p->id])->value('nilai_akhir'));
    }

    public function test_bb17_edit_nilai_tidak_membuat_duplikat(): void
    {
        $p = $this->pengajaranMilikGuru();
        $jumlah = Nilai::where('pengajaran_id', $p->id)->count();

        $this->actingAs($this->guru())->put("/guru/nilai/$p->id", $this->isiSemua($p))->assertSessionHasNoErrors();
        $this->actingAs($this->guru())->put("/guru/nilai/$p->id", $this->isiSemua($p))->assertSessionHasNoErrors();

        $this->assertSame($jumlah, Nilai::where('pengajaran_id', $p->id)->count());
        $this->assertSame(0, Nilai::where('pengajaran_id', $p->id)->where('nilai_akhir', '!=', 80)->count());
    }

    public function test_bb18_mengosongkan_baris_menghapus_nilai_siswa(): void
    {
        $p = $this->pengajaranMilikGuru();
        $s = $p->kelas->siswa->first();

        $this->actingAs($this->guru())->put("/guru/nilai/$p->id", $this->isiSemua($p, [
            $s->id => ['tugas' => null, 'uts' => null, 'uas' => null],
        ]))->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('nilai', ['siswa_id' => $s->id, 'pengajaran_id' => $p->id]);
    }

    public function test_bb19_menyisipkan_siswa_kelas_lain_ditolak(): void
    {
        $p = $this->pengajaranMilikGuru();
        $asing = Siswa::where('kelas_id', '!=', $p->kelas_id)->first();
        $data = $this->isiSemua($p);
        $data['nilai'][$asing->id] = ['tugas' => 90, 'uts' => 90, 'uas' => 90];

        $this->actingAs($this->guru())->put("/guru/nilai/$p->id", $data)->assertSessionHasErrors('nilai');
        $this->assertDatabaseMissing('nilai', ['siswa_id' => $asing->id, 'pengajaran_id' => $p->id]);
    }

    public function test_bb20_guru_menyimpan_nilai_pengajaran_guru_lain_ditolak_403(): void
    {
        $p = $this->pengajaranGuruLain();
        $sebelum = Nilai::where('pengajaran_id', $p->id)->sum('nilai_akhir');

        $this->actingAs($this->guru())->put("/guru/nilai/$p->id", $this->isiSemua($p))->assertForbidden();
        $this->assertEquals($sebelum, Nilai::where('pengajaran_id', $p->id)->sum('nilai_akhir'));
    }

    public function test_bb21_status_tuntas_tepat_pada_batas_kkm(): void
    {
        $p = $this->pengajaranMilikGuru(); // MTK, KKM 75
        $s = Siswa::where('user_id', $this->akun('siswa@siswaqu.test')->id)->first();
        $this->assertSame($p->kelas_id, $s->kelas_id);

        $this->actingAs($this->guru())->put("/guru/nilai/$p->id", $this->isiSemua($p, [
            $s->id => ['tugas' => 75, 'uts' => 75, 'uas' => 75],
        ]));
        $this->actingAs($this->akun('siswa@siswaqu.test'))->get('/siswa/nilai')
            ->assertSeeInOrder(['Matematika', '75.00', '75', 'Tuntas']);

        $this->actingAs($this->guru())->put("/guru/nilai/$p->id", $this->isiSemua($p, [
            $s->id => ['tugas' => 74, 'uts' => 75, 'uas' => 75],
        ]));
        $this->actingAs($this->akun('siswa@siswaqu.test'))->get('/siswa/nilai')
            ->assertSeeInOrder(['Matematika', '74.70', '75', 'Belum tuntas']);
    }

    public function test_bb22_siswa_hanya_melihat_nilai_sendiri(): void
    {
        $siswa = $this->akun('siswa@siswaqu.test')->siswa;
        $lain = Siswa::where('id', '!=', $siswa->id)->where('kelas_id', $siswa->kelas_id)->first();

        $this->actingAs($this->akun('siswa@siswaqu.test'))->get('/siswa/nilai?siswa_id='.$lain->id)
            ->assertOk()
            ->assertSee($siswa->nama)
            ->assertSee($siswa->nis)
            ->assertDontSee($lain->nis);
    }

    public function test_bb23_dashboard_siswa_menampilkan_ringkasan_dan_grafik(): void
    {
        $this->actingAs($this->akun('siswa@siswaqu.test'))->get('/siswa/dashboard')
            ->assertOk()
            ->assertSee('Rata-rata nilai akhir')
            ->assertSeeInOrder(['Mata pelajaran dinilai', '5'])
            ->assertSee('id="grafikNilai"', false);
    }

    public function test_bb24_dashboard_guru_menampilkan_rekap_kelas_yang_diajar(): void
    {
        $this->actingAs($this->guru())->get('/guru/dashboard')
            ->assertOk()
            ->assertSeeInOrder(['Kelas &amp; mapel diajar', '6'], false)
            ->assertSee('XII IPS 1 – Sejarah')
            ->assertSee('0/10 siswa')
            ->assertDontSee('Fisika');
    }

    public function test_bb25_siswa_mencetak_rapor_pdf(): void
    {
        $this->actingAs($this->akun('siswa@siswaqu.test'))->get('/siswa/nilai/rapor?periode=2026/2027|ganjil')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertDownload('Rapor_20260001_2026-2027_Ganjil.pdf');
    }

    public function test_bb26_admin_melihat_dan_mencetak_laporan_kelas(): void
    {
        $kelas = Kelas::where('nama_kelas', 'XI IPA 1')->first();
        $admin = $this->akun('admin@siswaqu.test');

        $this->actingAs($admin)->get("/admin/laporan?kelas=$kelas->id&periode=2026/2027|ganjil")
            ->assertOk()
            ->assertSee('Rata-rata mapel')
            ->assertSee($kelas->siswa->first()->nis);

        $this->actingAs($admin)->get("/admin/laporan/pdf?kelas=$kelas->id&periode=2026/2027|ganjil")
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_bb27_cetak_laporan_kelas_dengan_parameter_tidak_valid(): void
    {
        $admin = $this->akun('admin@siswaqu.test');

        $this->actingAs($admin)->get('/admin/laporan/pdf?kelas=1&periode=1999/2000|ganjil')->assertNotFound();
        $this->actingAs($admin)->from('/admin/laporan')->get('/admin/laporan/pdf')->assertSessionHasErrors(['kelas', 'periode']);
    }

    public function test_bb28_guru_mencetak_laporan_pengajaran_sendiri_dan_ditolak_milik_lain(): void
    {
        $this->actingAs($this->guru())->get('/guru/laporan/'.$this->pengajaranMilikGuru()->id.'/pdf')
            ->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->actingAs($this->guru())->get('/guru/laporan/'.$this->pengajaranGuruLain()->id.'/pdf')
            ->assertForbidden();
    }

    public function test_bb29_rumus_nilai_akhir_pada_model(): void
    {
        $this->assertSame(81.0, Nilai::hitungAkhir(80, 70, 90));
        $this->assertSame(74.7, Nilai::hitungAkhir(74, 75, 75));
        $this->assertSame(85.31, Nilai::hitungAkhir(85.5, 84.6, 85.7));
    }

    public function test_bb30_periode_tanpa_data_menampilkan_keadaan_kosong(): void
    {
        $guruBaru = User::create(['name' => 'Guru Baru', 'email' => 'baru@siswaqu.test', 'password' => 'password', 'role' => 'guru']);
        $guruBaru->guru()->create(['nip' => '1', 'nama' => 'Guru Baru', 'jenis_kelamin' => 'L']);

        $this->actingAs($guruBaru)->get('/guru/dashboard')->assertOk()->assertSee('Belum ada pengajaran');
        $this->actingAs($guruBaru)->get('/guru/nilai')->assertOk()->assertSee('Anda belum memiliki pengajaran');
        $this->actingAs($guruBaru)->get('/guru/laporan')->assertOk()->assertSee('Anda belum memiliki pengajaran');
    }
}
