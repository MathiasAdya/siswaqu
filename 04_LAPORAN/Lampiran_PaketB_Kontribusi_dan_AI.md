# Lampiran – Kontribusi dan Pernyataan Penggunaan Tools AI (Paket B)

## Kontribusi
**Prinka Shafa Maharatri Achzania (5025231262) – Paket B: Data Master (Admin)**

| Bagian | Hasil |
|---|---|
| CRUD kelas | `Admin/KelasController` + view `admin/kelas/*`: cari, filter tingkat, pagination, pilihan wali kelas (satu guru hanya wali di satu kelas), kelas yang masih punya siswa/pengajaran tidak bisa dihapus |
| CRUD mata pelajaran | `Admin/MataPelajaranController` + view `admin/mapel/*`: kode mapel otomatis huruf besar dan unik, KKM 0–100, mapel yang dipakai pengajaran tidak bisa dihapus |
| CRUD guru | `Admin/GuruController` + view `admin/guru/*`: akun login role guru dibuat otomatis dalam satu transaksi (password awal = NIP), edit ikut memperbarui nama/email akun, guru yang masih mengajar/menjadi wali tidak bisa dihapus |
| CRUD siswa | `Admin/SiswaController` + view `admin/siswa/*`: cari nama/NIS, filter kelas, pagination, akun role siswa dibuat otomatis (password awal = NIS), siswa yang sudah punya nilai tidak bisa dihapus |
| Pengajaran | `Admin/PengajaranController` + view `admin/pengajaran/*`: penugasan guru → kelas + mapel + periode (dasar hak input nilai Paket C), filter guru/kelas/periode, cegah pengajaran ganda, kelas tidak bisa diganti setelah ada nilai |
| Validasi & tampilan | Validasi server-side dengan pesan bahasa Indonesia (`PesanValidasi`), konfirmasi hapus, partial `aksi-crud` dan `form-crud`, tampilan responsif Bootstrap 5 |
| Pengujian | `tests/Feature/PaketBTest.php`: 22 kasus uji black-box (BB-31 – BB-52), seluruhnya lulus |
| Dokumentasi | Use Case Diagram, 4 Activity Diagram (login, tambah siswa, input nilai, lihat nilai) + sumber Graphviz, screenshot B01–B19, BAB I Pendahuluan, BAB II Analisis Kebutuhan dan Landasan Teori |

## Pernyataan Penggunaan Tools AI
Dalam pengerjaan Paket B saya menggunakan **Claude (Anthropic)** sebagai asisten untuk:
- menyusun PRD dan pembagian tugas tim;
- menyusun kode Laravel (controller, view Blade, route) berdasarkan PRD tim, lalu menyesuaikannya dengan struktur repo dan pola kode Paket A/C;
- menulis kasus uji PHPUnit;
- membuat Use Case dan Activity Diagram (Graphviz), mengambil sebagian screenshot aplikasi, serta menyusun draf BAB I dan BAB II.

Semua kode saya jalankan dan uji di laptop sendiri (MySQL, `php artisan test`: 52/52 kasus uji lulus saat Paket B digabung).
Hasilnya saya periksa, saya pahami, dan saya sesuaikan dengan ketentuan PRD. Saya bertanggung jawab penuh
atas isi kode dan laporan, dan siap menjelaskan setiap bagian saat presentasi.
