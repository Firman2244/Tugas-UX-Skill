# Konteks Proyek

**Produk:** fitur top-up e-wallet dari rekening bank di aplikasi mobile banking (bank secara umum; data riset dari pengguna BCA, BNI, dan bank digital BCA).
**Persona:** Farrel Abimanyu, mahasiswa 19–22 tahun.
**Masalah utama:** halaman input nominal tidak selalu menampilkan saldo yang bisa digunakan, saldo minimal, dan biaya admin, sehingga nominal dihitung atau ditebak dan top-up bisa gagal. Saat gagal, pengguna cemas saldo terpotong dan harus memastikan lewat mutasi atau layanan pelanggan.
**Batasan data:** riset dari 8 mahasiswa (U1–U8) dan rekap Likert 5 responden; belum dapat digeneralisasi. Target UX disusun sebagai usulan, lalu diuji pada uji kebergunaan 18 Desember 2026 (lihat bagian Status).

## Requirement (Worksheet 8)
| ID | Kebutuhan pengguna | Functional requirement | Prioritas |
| --- | --- | --- | --- |
| R1 | Tahu nominal maksimal saat mengetik | Tampilkan "Saldo yang bisa digunakan" di halaman input | Tinggi |
| R2 | Paham arti saldo, saldo minimal, biaya admin | Teks bantu bahasa awam | Tinggi |
| R3 | Isi nominal cepat tanpa takut melebihi batas | Tombol "Gunakan maksimal" dan nominal rekomendasi | Sedang |
| R4 | Diperingatkan sebelum PIN | Validasi nominal sebelum layar PIN, dengan saran nominal maksimal | Tinggi |
| R5 | Kepastian status uang dan penyebab saat gagal | Layar gagal: status dana, penyebab, nominal maksimal | Tinggi |
| R6 | Coba lagi tanpa menebak dan tanpa mengetik ulang | Tombol "Coba lagi dengan nominal maksimal" | Sedang |
| R7 | Tahu langkah berikutnya dan lama menunggu | Estimasi waktu, Cek Mutasi, Hubungi CS di layar hasil | Rendah |
| R8 | Pengalaman konsisten di semua jalur top-up | Komponen informasi saldo yang sama di e-wallet dan BCA Virtual Account | Sedang |

## Moment of truth
Saat mengetik nominal (informasi batas harus hadir) dan saat top-up gagal (kepastian status dana).

## Data simulasi purwarupa
Total Saldo Rp1.265.000; saldo minimal Rp50.000; biaya admin Rp1.000; saldo yang bisa digunakan (batas) Rp1.214.000. Angka ini contoh, bukan aturan bank.

## Status (per 19 Desember 2026)
| Hal | Status |
| --- | --- |
| Purwarupa HTML | `src/index.html` v0.5.0, GitHub Pages |
| Purwarupa Laravel + MySQL | `Laravel/UXSkill/` v0.7.0, https://uxskill.infinityfree.me |
| Spesifikasi turunan | `UX-SPEC.md`, `INTERACTION-SPEC.md`, `DESIGN-SYSTEM.md`, `ACCEPTANCE-CRITERIA.md` |
| Uji kebergunaan | Selesai 18 Desember 2026 (tanpa moderator, `/uji`), 9 responden |

Ringkasan hasil uji (rincian di dokumen Pengujian UX: 5.3 Analisa Hasil Kuesioner dan 5.4 Analisa UX):

| Req | Target | Hasil | Status |
| --- | --- | --- | --- |
| R1 | ≥80% menemukan nominal maksimal | 4/9 (44%) | Belum tercapai |
| R2 | ≥80% menjelaskan beda saldo | 4/9 (44%) jelas | Belum tercapai |
| R3 | Satu ketukan; chip tidak melebihi batas | Semua pengguna "Gunakan maksimal" mendapat Rp1.214.000 | Tercapai |
| R4 | Tidak sampai PIN untuk nominal pasti gagal | 3 dari 6 yang melihat peringatan memilih "Tetap lanjutkan" | Belum tercapai |
| R5 | ≥80% yakin dana aman di layar gagal | 4/5 (80%) | Tercapai (n = 5) |
| R6 | Coba ulang ≤2 ketukan | 2 peserta pulih dalam 4,8 dan 9,8 detik | Tercapai (n = 2) |

SUS rata-rata 76,9 (median 75). Masalah prioritas tinggi untuk iterasi berikutnya: opsi "Tetap lanjutkan" (R4), nominal maksimal dan angka Rp50.000 yang tertukar (R1, R3), penjelasan saldo (R2), dan pemulihan setelah gagal (R5–R7). Perbaikan ini belum diterapkan pada purwarupa.
