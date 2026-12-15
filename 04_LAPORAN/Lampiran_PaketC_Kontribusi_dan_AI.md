# Lampiran – Kontribusi dan Pernyataan Penggunaan Tools AI (Paket C)

## Kontribusi
**Mathias Adya D. S (5025231015) – Paket C: Nilai, Dashboard, dan Laporan**

| Bagian | Hasil |
|---|---|
| Input nilai massal guru | `Guru/NilaiController`, view `guru/nilai/*`, Gate `kelola-nilai` (guru hanya pengajaran miliknya), validasi 0–100 & baris lengkap, transaksi DB |
| Nilai akhir otomatis | Model `Nilai` (30% tugas + 30% UTS + 40% UAS, dihitung saat `saving`) |
| Lihat nilai siswa | `Siswa/NilaiController`, status tuntas/belum tuntas terhadap KKM, filter periode |
| Dashboard | Admin (kartu jumlah + grafik per kelas & per mapel), guru (rekap kelas + progres), siswa (ringkasan + grafik vs KKM) – Chart.js |
| Laporan PDF | Laporan kelas (admin), laporan pengajaran (guru), rapor siswa – dompdf |
| Pengujian | `tests/Feature/PaketCTest.php`: 30 kasus uji black-box, seluruhnya lulus |
| Dokumentasi | Screenshot C01–C20, BAB IV Implementasi, BAB V Pengujian, BAB VI Kesimpulan & Saran |
| Pendukung sementara | Skeleton proyek, migration/model/seeder, login & layout dasar agar Paket C dapat diuji sebelum fondasi Paket A digabung |

## Pernyataan Penggunaan Tools AI
Dalam pengerjaan Paket C saya menggunakan **Claude Code (Anthropic, model Claude Opus)** sebagai asisten pemrograman untuk:
- menyusun kode Laravel (controller, model, view Blade, migration, seeder) berdasarkan PRD tim;
- menulis kasus uji PHPUnit dan menjalankannya;
- mengambil screenshot aplikasi dan menyusun draf BAB IV–VI.

Semua kode dijalankan dan diuji pada lingkungan lokal (30/30 kasus uji lulus). Hasilnya saya periksa,
saya pahami, dan saya sesuaikan dengan ketentuan PRD. Saya bertanggung jawab penuh atas isi kode dan laporan,
dan siap menjelaskan setiap bagian saat presentasi.
