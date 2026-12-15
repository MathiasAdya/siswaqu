# SISWAQU – Sistem Informasi Akademik (Tim Mau Lulus)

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
Buat database kosong `siswaqu_test`, lalu jalankan `php artisan test` (30 kasus uji black-box Paket C).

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
