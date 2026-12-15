<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Pengajaran;
use App\Models\Siswa;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Data demo: 1 admin, 4 guru, 3 kelas, 5 mapel, 30 siswa, pengajaran 2 periode, nilai acak.
 * Satu pengajaran milik guru demo sengaja dibiarkan kosong untuk demo input nilai.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $faker->seed(2026);
        mt_srand(2026);
        $password = Hash::make('password');

        User::create(['name' => 'Administrator', 'email' => 'admin@siswaqu.test', 'password' => $password, 'role' => 'admin']);

        $dataGuru = [
            ['guru@siswaqu.test', '198501012010011001', 'Budi Santoso, S.Pd.', 'L'],
            ['sri.wahyuni@siswaqu.test', '198703152011012002', 'Sri Wahyuni, S.Pd.', 'P'],
            ['andi.pratama@siswaqu.test', '199002202015011003', 'Andi Pratama, M.Pd.', 'L'],
            ['dewi.lestari@siswaqu.test', '199106102016012004', 'Dewi Lestari, S.Si.', 'P'],
        ];
        $guru = collect($dataGuru)->map(function ($g) use ($password, $faker) {
            $user = User::create(['name' => $g[2], 'email' => $g[0], 'password' => $password, 'role' => 'guru']);

            return Guru::create([
                'user_id' => $user->id, 'nip' => $g[1], 'nama' => $g[2], 'jenis_kelamin' => $g[3],
                'no_hp' => '08'.$faker->numerify('##########'), 'alamat' => $faker->address(),
            ]);
        });

        $kelas = collect([['X IPA 1', 10], ['XI IPA 1', 11], ['XII IPS 1', 12]])
            ->map(fn ($k, $i) => Kelas::create(['nama_kelas' => $k[0], 'tingkat' => $k[1], 'wali_kelas_id' => $guru[$i]->id]));

        $mapel = collect([
            ['MTK', 'Matematika', 75], ['BIN', 'Bahasa Indonesia', 75], ['BIG', 'Bahasa Inggris', 70],
            ['FIS', 'Fisika', 70], ['SEJ', 'Sejarah', 72],
        ])->map(fn ($m) => MataPelajaran::create(['kode_mapel' => $m[0], 'nama_mapel' => $m[1], 'kkm' => $m[2]]));

        // 30 siswa, 10 per kelas. Siswa pertama = akun demo siswa@siswaqu.test.
        $siswa = collect();
        for ($i = 0; $i < 30; $i++) {
            $jk = $faker->randomElement(['L', 'P']);
            $nama = $i === 0 ? 'Rina Aprilia' : $faker->firstName($jk === 'L' ? 'male' : 'female').' '.$faker->lastName();
            $user = User::create([
                'name' => $nama,
                'email' => $i === 0 ? 'siswa@siswaqu.test' : 'siswa'.($i + 1).'@siswaqu.test',
                'password' => $password, 'role' => 'siswa',
            ]);
            $k = $kelas[intdiv($i, 10)];
            $umur = 15 + ($k->tingkat - 10);
            $siswa->push(Siswa::create([
                'user_id' => $user->id, 'kelas_id' => $k->id, 'nis' => sprintf('2026%04d', $i + 1), 'nama' => $nama,
                'jenis_kelamin' => $i === 0 ? 'P' : $jk,
                'tanggal_lahir' => $faker->dateTimeBetween('-'.($umur + 1).' years', "-$umur years")->format('Y-m-d'),
                'alamat' => $faker->address(),
            ]));
        }

        // Pengampu per mapel: MTK & SEJ → guru demo (Budi), BIN → Sri, BIG → Andi, FIS → Dewi.
        $pengampu = [0, 1, 2, 3, 0];
        $kemampuan = $siswa->mapWithKeys(fn ($s) => [$s->id => mt_rand(62, 90)]);
        $kemampuan[$siswa[0]->id] = 80; // siswa demo: campuran tuntas & belum tuntas

        foreach ([['2025/2026', 'genap'], ['2026/2027', 'ganjil']] as [$tahun, $semester]) {
            foreach ($kelas as $k) {
                foreach ($mapel as $m => $mp) {
                    $p = Pengajaran::create([
                        'guru_id' => $guru[$pengampu[$m]]->id, 'kelas_id' => $k->id, 'mapel_id' => $mp->id,
                        'tahun_ajaran' => $tahun, 'semester' => $semester,
                    ]);

                    if ($tahun === '2026/2027' && $k->nama_kelas === 'XII IPS 1' && $mp->kode_mapel === 'SEJ') {
                        continue; // dibiarkan kosong untuk demo input nilai
                    }

                    foreach ($siswa->where('kelas_id', $k->id) as $s) {
                        $acak = fn () => max(40, min(100, $kemampuan[$s->id] + mt_rand(-15, 12)));
                        Nilai::create([
                            'siswa_id' => $s->id, 'pengajaran_id' => $p->id,
                            'nilai_tugas' => $acak(), 'nilai_uts' => $acak(), 'nilai_uas' => $acak(),
                        ]);
                    }
                }
            }
        }
    }
}
