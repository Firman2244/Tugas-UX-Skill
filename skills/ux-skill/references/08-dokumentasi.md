# Tahap 8: Dokumentasi dan Perbandingan

## PRD (`README.md`)
- Identitas: nama produk, versi PRD, versi aplikasi, penulis, tanggal, tautan CHANGELOG.
- Tautan demo: website, source code, halaman uji.
- Bagian PRD: Objective, Release, Status Implementasi, Features, User Flow and Design, Analytics, Future Work, Pemangku Kepentingan, Risiko dan Kendala, Referensi, Peninjauan.
- Setiap fitur punya: Deskripsi, Fungsionalitas, Kegunaan yang diharapkan, Persyaratan non-fungsional, dan R-nomor.
- Analytics memuat target; setelah uji, tambahkan hasil dan statusnya (tercapai atau belum).

## CHANGELOG.md
- Hanya perubahan versi aplikasi, dengan kelompok Added / Changed / Removed / Fixed. Versi terbaru di atas.
- Perubahan dokumen (PRD, skill, spesifikasi) tidak dicatat di sini.

## AGENTS.md
Ringkasan proyek, struktur repositori, setup dan cara menjalankan (setiap versi), perintah build dan test, instruksi pengujian manual, gaya kode, aturan kerja, dokumen yang harus diperbarui, keamanan, commit dan PR, definisi selesai. Perbarui bila struktur, cara menjalankan, atau langkah uji berubah.

## Perbandingan PRD only vs PRD + UX Skill
| Bagian | Isi |
| --- | --- |
| Artefak | Bentuk PRD, fitur, jumlah rilis, wireframe, spesifikasi, aturan kerja, deployment, versi database |
| Purwarupa | Layar, fitur, dukungan uji, aksesibilitas |
| Proses | Urutan kerja, keterlacakan, pencatatan perubahan, pencegahan klaim tanpa bukti |
| Hasil uji | Hanya untuk purwarupa yang benar-benar diuji |
| Simpulan dan batasan | Apa yang dapat dan tidak dapat disimpulkan (waktu kerja, bukan eksperimen terkendali) |

## Cek
- Versi aplikasi, jumlah peserta, dan angka hasil uji sama di README, spesifikasi, perbandingan, dan dokumen Pengujian UX.
- Tidak ada data sensitif (`.env`, kata sandi, data pribadi peserta) di repositori.
