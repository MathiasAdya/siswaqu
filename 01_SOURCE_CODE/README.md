# My Student Portal – Sistem Informasi Akademik (Tim Mau Lulus)

Aplikasi web Laravel 11 + MySQL + Bootstrap 5. Peran: admin, guru, siswa.

## Instalasi
```bash
composer install
cp .env.example .env        # atur DB_DATABASE=siswaqu, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```
Akun demo (password `password`): `admin@siswaqu.test`, `guru@siswaqu.test`, `siswa@siswaqu.test`.

## Pengujian
Buat database kosong `siswaqu_test`, lalu jalankan `php artisan test`
(71 kasus uji black-box: BB-01–BB-30 Paket C di `PaketCTest`, BB-31–BB-52 Paket B di `PaketBTest`,
BB-53–BB-71 Paket A di `PaketATest`).

## Fitur Paket A – Fondasi, auth, integrasi
| Route | Peran | Fitur |
|---|---|---|
| `/login`, `/logout` | semua | Login email + password (dibatasi 10 percobaan/menit), redirect ke dashboard sesuai role, logout dengan pesan |
| `/profil/password` | semua | Ganti password (wajib password lama, minimal 8 karakter, konfirmasi) |
| `/admin/users` | admin | Kelola akun: cari, filter role, tambah akun admin, ubah nama/email, reset password (ke NIP/NIS/`password` atau password baru), hapus akun admin |
| – | – | `RoleMiddleware` (`role:admin`, `role:guru`, `role:siswa`), layout Bootstrap 5 responsif dengan sidebar per role, halaman error 403/404/419/500 |

Akun guru dan siswa tidak bisa dihapus dari menu Akun user (dihapus lewat menu Guru/Siswa supaya datanya ikut terhapus).
Admin juga tidak bisa menghapus akunnya sendiri atau admin terakhir.

## Fitur Paket B – Data master (admin)
| Route | Peran | Fitur |
|---|---|---|
| `/admin/kelas` | admin | CRUD kelas + wali kelas (satu guru hanya wali di satu kelas), cari & filter tingkat |
| `/admin/mapel` | admin | CRUD mata pelajaran + KKM, kode otomatis huruf besar |
| `/admin/guru` | admin | CRUD guru; akun login role guru dibuat otomatis (password awal = NIP) |
| `/admin/siswa` | admin | CRUD siswa + cari, filter kelas, pagination; akun role siswa dibuat otomatis (password awal = NIS) |
| `/admin/pengajaran` | admin | Atur guru → kelas + mapel + periode; dasar hak input nilai guru (Paket C) |

Data yang masih dipakai tidak bisa dihapus (muncul pesan, bukan error): kelas yang masih punya siswa/pengajaran,
mapel yang dipakai pengajaran, guru yang masih mengajar/menjadi wali, siswa atau pengajaran yang sudah punya nilai.
Kelas pada pengajaran yang sudah bernilai juga tidak bisa diganti.

## Fitur Paket C – Nilai, dashboard, laporan
| Route | Peran | Fitur |
|---|---|---|
| `/admin/dashboard` | admin | Kartu jumlah + grafik rata-rata per kelas & per mapel (Chart.js) |
| `/admin/laporan` | admin | Laporan nilai per kelas + PDF |
| `/guru/dashboard` | guru | Rekap kelas yang diajar + progres pengisian |
| `/guru/nilai` | guru | Input nilai massal (hanya pengajaran milik sendiri) |
| `/guru/laporan` | guru | Laporan nilai per pengajaran + PDF |
| `/siswa/dashboard` | siswa | Ringkasan nilai sendiri + grafik |
| `/siswa/nilai` | siswa | Tabel nilai + status tuntas + rapor PDF |

Nilai akhir = 30% tugas + 30% UTS + 40% UAS, dihitung otomatis di model `Nilai`.
