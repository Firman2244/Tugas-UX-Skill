# Perbandingan: PRD only vs PRD + UX Skill

Proyek yang sama (Top-up E-Wallet Mobile Banking, mata kuliah Rekayasa Interaksi), dikerjakan dalam dua repositori:

| | PRD only | PRD + UX Skill |
| --- | --- | --- |
| Repositori | [Firman2244/RekayasaInteraksi](https://github.com/Firman2244/RekayasaInteraksi) | [Firman2244/Tugas-UX-Skill](https://github.com/Firman2244/Tugas-UX-Skill) (repositori ini) |
| Panduan kerja | PRD dan worksheet | PRD + `skills/ux-skill/` (8 tahap, 9 berkas referensi) + `AGENTS.md` |

> **Cara membaca dokumen ini.** Perbandingan di bawah adalah perbandingan **artefak dan proses** yang tercatat di kedua repositori per 19 Desember 2026. Ini bukan perbandingan hasil uji pengguna dan bukan eksperimen terkendali (lihat bagian 5). Uji kebergunaan hanya dilakukan pada purwarupa PRD + UX Skill. Bagian yang tidak dapat dinilai dari isi repositori ditulis demikian.

## 1. Perbandingan artefak
| Aspek | PRD only | PRD + UX Skill |
| --- | --- | --- |
| Bentuk PRD | `README.md` (dikonversi dari `.docx` pada 18 Des 2026) dan file `.docx` | `README.md` yang menjadi sumber kebenaran, dengan tabel "Status Implementasi" |
| Versi PRD | 0.1 (draf) | 0.2 (diperbarui dengan hasil uji); versi aplikasi dicatat terpisah (HTML 0.5.0, Laravel 0.7.0) |
| Fitur yang tercakup di purwarupa (menurut README/CHANGELOG masing-masing) | Fitur 1-4; Fitur 5, layar Mutasi, dan Pusat Bantuan belum | Fitur 1-5, ditambah layar Mutasi (dengan empty state) dan Pusat Bantuan |
| Jumlah rilis tercatat di CHANGELOG | 2 (0.1.0, 0.2.0) + rencana | 9 (0.1.0, 0.2.0, 0.3.0, 0.4.0, 0.4.1, 0.4.2, 0.5.0, 0.6.0, 0.7.0) |
| Rilis terakhir | 23 Nov 2026 | 18 Des 2026 (0.7.0: halaman uji kebergunaan di versi Laravel) |
| Wireframe | 3 layar (`wireframe-topup.png`); 8 layar ada di Worksheet 12 (`.docx`), foldernya `wireframe-8-layar/` baru ditambahkan 18 Des 2026 | 8 layar (`docs/wireframe/`) |
| Spesifikasi turunan | Tidak ada | `UX-SPEC.md`, `INTERACTION-SPEC.md`, `DESIGN-SYSTEM.md`, `ACCEPTANCE-CRITERIA.md` (disusun 18 Des 2026) |
| Aturan kerja tertulis untuk agent | Tidak ada | `AGENTS.md`: keterlacakan ke R1-R8, larangan klaim tanpa bukti, konvensi kode, definisi selesai |
| Konvensi aksesibilitas tertulis | Hanya di persyaratan non-fungsional PRD (mis. status tidak hanya dengan warna) | Ditulis di `AGENTS.md` dan `05-prototype.md` (target 44 px, mode terang/gelap, reduced-motion), lalu dirinci di `DESIGN-SYSTEM.md` |
| Dukungan uji kebergunaan di purwarupa | Tidak tercatat | Parameter `?uji` dan `?uji&gagal` (v0.4.0, v0.5.0); halaman `/uji` dengan tugas, kuesioner, SUS, metrik otomatis, dan rekap (v0.7.0) |
| Uji kebergunaan dengan pengguna | Tidak dilakukan | 18 Des 2026, 9 responden tanpa moderator: SUS 76,9; target R3, R5, R6 tercapai, R1, R2, R4 belum |
| Deployment | Tidak ada sebelumnya; ditambahkan workflow GitHub Pages pada 18 Des 2026 | GitHub Actions ke GitHub Pages sejak 29 Nov 2026 |
| Versi Laravel + MySQL (ditambahkan 18 Des 2026) | Folder `Code Project Laravel/PRDonly/`: tabel `rekening`, `e_wallets`, `transaksi_topup`; tanpa layar Mutasi sehingga riwayat hanya lewat `GET /transaksi` | Folder `Laravel/UXSkill/`: tabel `rekening`, `tujuan_topup`, `transaksi_topup`; layar Mutasi membaca riwayat dari database |
| Berkas purwarupa di repositori | `prototype/index.html` (dibuat 23 Nov 2026; baru dimasukkan ke repositori 18 Des 2026 dari salinan lokal karena sebelumnya tidak ter-push) | `src/index.html` (v0.5.0) |

## 2. Perbandingan purwarupa
Dibandingkan dengan membaca kode kedua `index.html` dan menjalankannya di browser (18 Des 2026). Ini perbandingan fitur dan tampilan, bukan uji pengguna.

| Aspek | PRD only (`prototype/index.html`) | PRD + UX Skill (`src/index.html` v0.5.0) |
| --- | --- | --- |
| Layar | 8 layar alur utama + layar Memproses | Sama, ditambah Mutasi dan Pusat Bantuan |
| Mutasi, Bantuan, Cek Mutasi, Hubungi CS, Baca aturan lengkap | Hanya toast "di luar alur prototipe" | Membuka layar sungguhan; tombol kembali ke layar asal |
| Jalur BCA Virtual Account (Fitur 5, R8) | Tidak ada | Ada, memakai Input Nominal yang sama |
| Cara mensimulasikan gagal | Kotak centang di atas ponsel (gagal satu kali bila nominal di atas Rp1.150.000, padahal batas Rp1.214.000) | Pilihan "Tetap lanjutkan (tidak disarankan)" pada peringatan; gagal hanya bila nominal melebihi batas |
| Dukungan uji kebergunaan | Tidak ada; petunjuk skenario selalu terlihat | `?uji` menyembunyikan petunjuk; `?uji&gagal` membuka layar Gagal |
| Indikator langkah | Tidak ada | "Langkah 1 dari 4" sampai "Langkah 4 dari 4" |
| Hint validasi untuk pembaca layar (`aria-live`) | Tidak ada | Ada |
| Tampilan | Gaya wireframe mid-fidelity | Bingkai ponsel, kartu saldo gradien, ikon menu, animasi (dimatikan oleh reduced-motion) |

## 3. Perbandingan proses
| Aspek | PRD only | PRD + UX Skill |
| --- | --- | --- |
| Urutan kerja | Mengikuti urutan worksheet (insight → requirement → IA → flow → wireframe → purwarupa) | Urutan yang sama, ditulis sebagai tahap 1-7 dengan templat dan cek per tahap |
| Keterlacakan requirement → layar | Requirement disebut di PRD dan worksheet; tidak ada tabel pemetaan ke layar | Aturan "jangan menambah fitur tanpa requirement" di `AGENTS.md`; pemetaan R→layar→komponen di `UX-SPEC.md` bagian 2 |
| Pencatatan perubahan | CHANGELOG mencatat perubahan dokumen dan aplikasi | CHANGELOG hanya untuk perubahan aplikasi dengan kelompok Added/Changed/Removed/Fixed; perubahan dokumen dipisah |
| Pencegahan klaim tanpa bukti | Penanda `[USULAN]` pada PRD | Penanda `[USULAN]` ditambah aturan eksplisit di `SKILL.md` dan `AGENTS.md` (jangan mengarang kutipan, jumlah responden, atau hasil uji) |
| Pemeriksaan sebelum menyerahkan hasil | Tidak tertulis | Daftar periksa di `SKILL.md` dan "Definisi selesai" di `AGENTS.md` |

## 4. Apa yang dapat dan tidak dapat disimpulkan
Dapat disimpulkan dari isi repositori:
- Repositori PRD + UX Skill memuat lebih banyak dokumentasi proses dan aturan kerja yang tertulis, serta riwayat rilis yang lebih rinci.
- Purwarupa pada repositori PRD + UX Skill mencakup seluruh fitur PRD (Fitur 1-5); catatan repositori PRD only menyebut Fitur 5, Mutasi, dan Pusat Bantuan belum tercakup.
- Purwarupa pada repositori PRD + UX Skill memiliki fasilitas pendukung uji (`?uji`, `?uji&gagal`, halaman `/uji`) dan deployment otomatis, serta sudah diuji dengan 9 responden; hasil uji menunjukkan target yang tercapai (R3, R5, R6) dan yang belum (R1, R2, R4).

**Tidak** dapat disimpulkan:
- Bahwa UX Skill **menyebabkan** perbedaan di atas (lihat bagian 5).
- Bahwa salah satu purwarupa lebih mudah dipakai pengguna. Tidak ada uji pembanding; uji kebergunaan dilakukan pada purwarupa PRD + UX Skill, sehingga tidak ada data PRD only untuk dibandingkan.

## 5. Batasan perbandingan
1. **Waktu kerja tidak setara.** Purwarupa HTML repositori PRD only terakhir diperbarui 23 November (versi Laravel ditambahkan 18 Desember); purwarupa HTML repositori PRD + UX Skill dikerjakan sampai 13 Desember, lalu versi Laravel dan uji kebergunaan pada 18 Desember. Sebagian perbedaan fitur dan jumlah rilis dapat berasal dari waktu yang lebih panjang, bukan dari UX Skill.
2. **Bukan eksperimen terkendali.** Penulis, topik, dan sumber riset sama; tidak ada pengulangan, pembanding buta, atau metrik yang disepakati sebelumnya.
3. **Dokumen spesifikasi ditulis belakangan.** `UX-SPEC.md`, `INTERACTION-SPEC.md`, `DESIGN-SYSTEM.md`, dan `ACCEPTANCE-CRITERIA.md` disusun pada 18 Desember 2026 dari purwarupa v0.5.0 yang sudah ada. Keempatnya tidak memengaruhi cara purwarupa dibuat; nilainya adalah dokumentasi dan pemeriksaan, bukan penyebab.
4. **Purwarupa PRD only baru dimasukkan ke repositori pada 18 Desember 2026** dari salinan lokal; isinya adalah versi 23 November (sesuai CHANGELOG 0.2.0 repositori tersebut).

## 6. Kesimpulan
Berdasarkan isi kedua repositori, pendekatan PRD + UX Skill menghasilkan dokumentasi proses yang lebih lengkap, aturan kerja yang tertulis, cakupan fitur yang penuh, dan fasilitas uji pada purwarupa (bagian 1 dan 2). Hubungan sebab-akibat antara UX Skill dan hasil tersebut belum dapat dipastikan karena waktu pengerjaan berbeda dan tidak ada uji pembanding. Untuk menjawabnya diperlukan: waktu kerja yang setara, dan uji kebergunaan dengan tugas serta peserta yang sama pada kedua purwarupa.
