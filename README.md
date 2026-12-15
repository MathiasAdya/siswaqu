# My Student Portal – Sistem Informasi Akademik

Final Project Web Framework (PBL) — Tim **Mau Lulus**

| NRP | Nama | Paket |
|---|---|---|
| 5025231127 | Faisal Azmi Sirajuddin | A – Fondasi, Auth, dan Integrasi |
| 5025231262 | Prinka Shafa Maharatri Achzania | B – Data Master (Admin) |
| 5025231015 | Mathias Adya D. S | C – Nilai, Dashboard, dan Laporan |

My Student Portal adalah sistem informasi akademik sekolah berbasis web. Admin mengelola data master
(siswa, guru, kelas, mata pelajaran, pengajaran), guru menginput nilai hanya untuk kelas dan mapel
yang diajarnya, dan siswa melihat nilainya sendiri. Dashboard menampilkan rekap jumlah data dan
grafik rata-rata nilai, dan laporan nilai bisa dicetak ke PDF.

![Dashboard admin](03_DOKUMENTASI/screenshot/C02_admin_dashboard.png)

## Fitur

| Fitur | Admin | Guru | Siswa |
|---|---|---|---|
| Login / logout / ganti password | ✓ | ✓ | ✓ |
| Dashboard | Rekap semua data + 2 grafik | Rekap kelas yang diajar | Ringkasan nilai sendiri |
| Kelola akun user + reset password | ✓ | – | – |
| CRUD kelas, mapel, guru, siswa | ✓ | – | – |
| Atur pengajaran (guru → kelas + mapel + periode) | ✓ | – | – |
| Input / edit nilai | – | Hanya pengajaran sendiri | – |
| Lihat nilai | Semua | Kelas yang diajar | Hanya milik sendiri |
| Laporan nilai PDF | Per kelas | Per pengajaran | Rapor sendiri |

- Hak akses dicek di server lewat middleware `role:admin`, `role:guru`, `role:siswa`. Akses ilegal → halaman 403.
- Akun guru/siswa dibuat otomatis saat data guru/siswa ditambahkan (password awal = NIP/NIS).
- Nilai akhir = 30% tugas + 30% UTS + 40% UAS, status tuntas jika ≥ KKM.
- Semua form divalidasi di server dengan pesan bahasa Indonesia; hapus data memakai konfirmasi,
  dan data yang masih dipakai ditolak dengan pesan (bukan error).
- Tampilan responsif (Bootstrap 5): sidebar berubah menjadi menu geser di HP.

## Teknologi

| Komponen | Pilihan |
|---|---|
| Framework | Laravel 11 (PHP ≥ 8.2) |
| Database | MySQL / MariaDB |
| Frontend | Blade + Bootstrap 5.3 + Bootstrap Icons (CDN) |
| Grafik | Chart.js 4 (CDN) |
| PDF | barryvdh/laravel-dompdf |
| Auth | Manual (`LoginController` + session) + `RoleMiddleware` |

## Struktur folder

```
├── 01_SOURCE_CODE/   aplikasi Laravel
├── 02_DATABASE/      database.sql, ERD.png
├── 03_DOKUMENTASI/   UseCase.png, ActivityDiagram_*.png, sumber-diagram/, screenshot/
├── 04_LAPORAN/       bab laporan per paket → Laporan_Final_Project.pdf
├── 05_VIDEO_DEMO/    Video_Demo.mp4 / link YouTube
└── README.md
```

## Instalasi

Kebutuhan: PHP 8.2+ (XAMPP boleh), Composer, MySQL/MariaDB. Ekstensi PHP `zip`, `pdo_mysql`, `mbstring`,
`gd` (untuk dompdf) aktif di `php.ini`.

```bash
git clone https://github.com/MathiasAdya/siswaqu.git
cd siswaqu/01_SOURCE_CODE
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
```

Buat database kosong `siswaqu` (phpMyAdmin → New), sesuaikan `DB_USERNAME`/`DB_PASSWORD` di `.env`, lalu:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Buka http://127.0.0.1:8000. Alternatif tanpa migration: import `02_DATABASE/database.sql` lewat phpMyAdmin.

### Akun demo (password `password`)

| Role | Email |
|---|---|
| Admin | `admin@siswaqu.test` |
| Guru | `guru@siswaqu.test` (Budi Santoso, S.Pd.) |
| Siswa | `siswa@siswaqu.test` (Rina Aprilia, X IPA 1) |

Seeder juga membuat 4 guru, 3 kelas, 5 mapel, 30 siswa, pengajaran 2 periode, dan nilai acak.

## Database

7 tabel utama: `users`, `guru`, `kelas`, `siswa`, `mata_pelajaran`, `pengajaran`, `nilai`.

![ERD](02_DATABASE/ERD.png)

## Pengujian

Buat database kosong `siswaqu_test`, lalu jalankan `php artisan test`.
Ada **71 kasus uji black-box** (seluruhnya lulus):

| File | Kasus | Cakupan |
|---|---|---|
| `tests/Feature/PaketCTest.php` | BB-01 – BB-30 | Nilai, dashboard, laporan PDF |
| `tests/Feature/PaketBTest.php` | BB-31 – BB-52 | CRUD data master |
| `tests/Feature/PaketATest.php` | BB-53 – BB-71 | Login, logout, ganti password, otorisasi, kelola akun, seeder |

## Screenshot

| Login | Kelola akun user | Reset password |
|---|---|---|
| ![](03_DOKUMENTASI/screenshot/A01_login.png) | ![](03_DOKUMENTASI/screenshot/A08_admin_users_daftar.png) | ![](03_DOKUMENTASI/screenshot/A13_admin_users_reset_sukses.png) |

| Data siswa | Pengajaran | Input nilai guru |
|---|---|---|
| ![](03_DOKUMENTASI/screenshot/B10_admin_siswa_daftar.png) | ![](03_DOKUMENTASI/screenshot/B14_admin_pengajaran_daftar.png) | ![](03_DOKUMENTASI/screenshot/C07_guru_input_nilai_pratinjau.png) |

| Nilai siswa | Rapor PDF | Tampilan HP |
|---|---|---|
| ![](03_DOKUMENTASI/screenshot/C13_siswa_nilai.png) | ![](03_DOKUMENTASI/screenshot/C18_pdf_rapor_siswa.png) | ![](03_DOKUMENTASI/screenshot/A18_sidebar_mobile.png) |

Semua screenshot ada di `03_DOKUMENTASI/screenshot/` (A = Paket A, B = Paket B, C = Paket C).

## Alur kerja Git

`main` + satu branch per orang (`paket-a`, `paket-b`, `paket-c`). Commit kecil dan sering
(`feat: crud kelas`), lalu pull request ke `main`.
