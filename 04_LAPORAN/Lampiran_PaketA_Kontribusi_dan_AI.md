# Lampiran – Kontribusi dan Pernyataan Penggunaan Tools AI (Paket A)

## Kontribusi
**Faisal Azmi Sirajuddin (5025231127) – Paket A: Fondasi, Auth, dan Integrasi**

| Bagian | Hasil |
|---|---|
| Autentikasi | Login (dibatasi 10 percobaan/menit), logout dengan pesan, ganti password (password lama wajib, minimal 8 karakter), redirect ke dashboard sesuai role |
| Otorisasi | `RoleMiddleware` (`role:admin`, `role:guru`, `role:siswa`), halaman error 403, 404, 419, 500 dengan desain seragam |
| Kelola akun user | `Admin/UserController` + view `admin/users/*`: cari, filter role, tambah akun admin, ubah nama/email (ikut mengubah nama di data guru/siswa), reset password ke password awal (NIP/NIS) atau password baru, hapus akun admin dengan pengaman (bukan akun sendiri, bukan admin terakhir, akun guru/siswa lewat menu masing-masing) |
| Layout & integrasi | Penyempurnaan layout (warna sidebar penuh, teks pagination bahasa Indonesia), tes integrasi fondasi dengan Paket B & C (71/71 kasus uji lulus), penggabungan laporan |
| Database | `02_DATABASE/database.sql` (hasil `migrate:fresh --seed`), `02_DATABASE/ERD.png` + sumber `erd.dot` |
| Pengujian | `tests/Feature/PaketATest.php`: 19 kasus uji black-box (BB-53 – BB-71) |
| Dokumentasi | `README.md` (deskripsi, fitur, instalasi, akun demo, ERD, screenshot), screenshot A01–A19, diagram arsitektur MVC, BAB III Perancangan Sistem |

## Pernyataan Penggunaan Tools AI
Dalam pengerjaan Paket A saya menggunakan **Claude (Anthropic)** sebagai asisten untuk:
- menyusun kode Laravel (controller, view Blade, route, halaman error) berdasarkan PRD tim dan pola kode Paket B/C;
- menulis kasus uji PHPUnit dan menjalankannya;
- membuat ERD dan diagram arsitektur (Graphviz), mengambil screenshot aplikasi, serta menyusun draf README dan BAB III.

Semua kode dijalankan dan diuji (71/71 kasus uji lulus). Hasilnya saya periksa, saya pahami, dan saya
sesuaikan dengan ketentuan PRD. Saya bertanggung jawab penuh atas isi kode dan laporan, dan siap
menjelaskan setiap bagian saat presentasi.
