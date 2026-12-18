# Top-up E-Wallet Mobile Banking

**Product Requirement Document (PRD)** · Proyek mata kuliah Rekayasa Interaksi (UX)

| | |
| --- | --- |
| **Nama Produk** | Fitur Top-up E-Wallet pada Aplikasi Mobile Banking |
| **Versi PRD** | 0.2 (diperbarui dengan hasil uji kebergunaan, 19 Desember 2026) |
| **Versi aplikasi (purwarupa)** | 0.7.0 (Laravel); HTML di `src/` tetap 0.5.0 |
| **Penulis** | Firman Maulana Bhagaskara (202310370311355) |
| **Tanggal Pembuatan** | 23 November 2026 |
| **Riwayat versi aplikasi** | [CHANGELOG.md](CHANGELOG.md) |

**Deskripsi Produk:** Purwarupa fitur top-up e-wallet dari rekening bank di aplikasi mobile banking (bank secara umum; data riset dari pengguna BCA, BNI, dan bank digital BCA) yang menampilkan saldo yang bisa digunakan, memperingatkan pengguna sebelum PIN, dan memberi kepastian status dana saat top-up gagal. Persona: Farrel Abimanyu, mahasiswa 19–22 tahun.

> Semua data pada purwarupa adalah simulasi (tanpa integrasi bank). Angka saldo minimal, biaya admin, dan biaya otomatis hanya contoh; aturan sebenarnya ditetapkan bank.

## Demo dan Source Code
- Source code purwarupa: [`src/index.html`](src/index.html) (satu file HTML, tanpa dependensi, data simulasi).
- Versi Laravel + database MySQL: folder [`Laravel/UXSkill/`](Laravel/UXSkill/). Dijalankan lokal dengan Laragon (`composer install`, `php artisan migrate --seed`); langkah lengkap di [`Laravel/UXSkill/README.md`](Laravel/UXSkill/README.md). GitHub Pages hanya menampilkan versi HTML karena tidak dapat menjalankan PHP; versi Laravel dipublikasikan di InfinityFree.
- Mode uji kebergunaan: tambahkan `?uji` di alamat (misalnya `.../?uji`) untuk menyembunyikan petunjuk alur. Tambahkan `&gagal` (`.../?uji&gagal`) untuk membuka purwarupa langsung di layar top-up gagal.
- Jalankan lokal: buka `src/index.html` di browser, atau gunakan ekstensi Live Server di VS Code.
- Cara mencoba: ketik `1215000` di kolom nominal lalu tekan Lanjut; muncul peringatan dengan pilihan "Gunakan nominal maksimal", "Ubah nominal", atau "Tetap lanjutkan". Nominal sampai batas maksimal (Rp1.214.000) langsung berhasil. Bila memilih "Tetap lanjutkan" dengan nominal di atas batas, top-up gagal setelah PIN dan layar gagal menawarkan "Coba lagi dengan nominal maksimal".
- Sejak v0.2.0: tombol Mutasi dan Bantuan di Beranda, "Cek Mutasi" dan "Hubungi CS" di layar gagal, serta "Baca aturan lengkap" membuka layar sungguhan; di Pilih E-Wallet tersedia jalur "Atau top-up via BCA Virtual Account".
- Website versi HTML (GitHub Pages): https://firman2244.github.io/Tugas-UX-Skill/ (lihat bagian Deployment).
- Website versi Laravel + MySQL (InfinityFree): https://uxskill.infinityfree.me (riwayat transaksi dalam JSON: https://uxskill.infinityfree.me/transaksi)
- Uji kebergunaan (tugas + kuesioner + metrik otomatis dalam satu halaman): https://uxskill.infinityfree.me/uji
- Hasil Pengujian UX (kuesioner, bukti penyebaran, analisa hasil kuesioner, analisa UX): https://drive.google.com/drive/folders/1KvqaadAQmMk_XR49x3NaNwRnp8fnDyuH?usp=sharing

## Pengembangan dengan UX Skill dan AI Agent
Repositori ini memakai [UX Skill](skills/ux-skill/SKILL.md) dan [AGENTS.md](AGENTS.md) sebagai panduan kerja AI agent. UX Skill menetapkan urutan kerja 8 tahap: insight dan requirement, information architecture, user flow, wireframe, purwarupa, uji kebergunaan, spesifikasi turunan (UX-SPEC, INTERACTION-SPEC, DESIGN-SYSTEM, ACCEPTANCE-CRITERIA), serta dokumentasi dan perbandingan. Setiap tahap punya templat dan cek di `skills/ux-skill/references/`. AGENTS.md memuat konteks proyek, struktur berkas, dan aturan yang harus dipatuhi agent (misalnya tidak mengklaim hasil uji yang belum dilakukan dan selalu memperbarui CHANGELOG).

## Dokumen Spesifikasi UX
Dokumen berikut menerangkan purwarupa v0.5.0 dan disusun dari kode serta PRD ini (bukan mendahului purwarupa). Versi Laravel (0.6.0 dan 0.7.0) memakai tampilan dan alur yang sama; perbedaannya dicatat di INTERACTION-SPEC bagian 8 dan 9. Hasil uji kebergunaan 18 Desember 2026 sudah dimasukkan ke UX-SPEC dan ACCEPTANCE-CRITERIA.

| Dokumen | Isi |
| --- | --- |
| [UX-SPEC.md](UX-SPEC.md) | Keterlacakan R1-R8 → layar → komponen, inventaris layar, alur, keadaan layar, kesenjangan yang diketahui |
| [INTERACTION-SPEC.md](INTERACTION-SPEC.md) | Perilaku tiap layar, aturan data, parameter URL, waktu dan gerak |
| [DESIGN-SYSTEM.md](DESIGN-SYSTEM.md) | Warna, tipografi, jarak, komponen, aksesibilitas, rasio kontras yang dihitung |
| [ACCEPTANCE-CRITERIA.md](ACCEPTANCE-CRITERIA.md) | Kriteria penerimaan per requirement dan hasil pemeriksaan fungsional |
| [PERBANDINGAN-PRD-vs-UX-SKILL.md](PERBANDINGAN-PRD-vs-UX-SKILL.md) | Perbandingan pengerjaan PRD only dengan PRD + UX Skill beserta batasannya |

## 1. Objective
**Tujuan bisnis:** Mengurangi top-up gagal akibat nominal yang melebihi saldo yang bisa digunakan, serta mengurangi pengecekan mutasi dan aduan ke Layanan Pelanggan setelah top-up gagal, sehingga kepercayaan nasabah terhadap mobile banking meningkat.

**Tujuan produk:** Pengguna mengetahui nominal maksimal top-up tepat saat mengetik nominal, diperingatkan sebelum PIN bila nominal tidak bisa diproses, dan mendapat kepastian status dana (terpotong atau tidak) beserta langkah berikutnya bila top-up gagal.

## 2. Release
**Versi rilis:** V0.1, V0.2, V0.3, dan V1.0 (4 iterasi purwarupa dalam 1 minggu) [USULAN].

**Jadwal rilis:** Waktu pengerjaan 1 minggu, selesai Senin, 30 November 2026. V0.1 Selasa, 24 November (PRD draf, Fitur 1 dan 2); V0.2 Kamis, 26 November (Fitur 3: layar top-up gagal); V0.3 Sabtu, 28 November (Fitur 4 dan 5, uji kebergunaan singkat); V1.0 Senin, 30 November (perbaikan dari uji dan versi final) [USULAN]. Urutan mengikuti prioritas Worksheet 8: kebutuhan Tinggi (R1, R2, R4, R5) dirilis lebih dulu. Realisasi versi aplikasi dicatat di [CHANGELOG.md](CHANGELOG.md).

**Fitur utama rilis:** Saldo yang bisa digunakan di halaman input nominal; peringatan sebelum PIN; layar gagal dengan status dana, penyebab, dan langkah berikutnya; pengisian nominal cepat; informasi yang konsisten di semua jalur top-up.

## Status Implementasi
| Fitur | Prioritas | Status |
| --- | --- | --- |
| Fitur 1: Saldo yang bisa digunakan dan teks bantu | Tinggi | Ada di purwarupa |
| Fitur 2: Validasi nominal sebelum PIN | Tinggi | Ada di purwarupa |
| Fitur 3: Layar top-up gagal | Tinggi/Sedang/Rendah | Ada di purwarupa (Cek Mutasi dan Hubungi CS membuka layar Mutasi dan Bantuan) |
| Fitur 4: Pengisian nominal cepat | Sedang | Ada di purwarupa |
| Fitur 5: Konsistensi antarjalur | Sedang | Ada di purwarupa (jalur e-wallet dan BCA Virtual Account memakai halaman Input Nominal yang sama) |

Uji kebergunaan sudah dilakukan pada 18 Desember 2026 (tanpa moderator, 9 responden, versi Laravel `/uji`). Target R3, R5, dan R6 tercapai; R1, R2, dan R4 belum tercapai. Rincian di bagian 5 (Analytics) dan di folder [Pengujian UX](https://drive.google.com/drive/folders/1KvqaadAQmMk_XR49x3NaNwRnp8fnDyuH?usp=sharing). Perbaikan dari hasil uji belum diterapkan pada purwarupa.

## 3. Features

### Fitur 1: Saldo yang Bisa Digunakan dan Teks Bantu (R1, R2 · Prioritas Tinggi)
- **Deskripsi:** Halaman input nominal menampilkan "Saldo yang bisa digunakan" (Total Saldo dikurangi saldo mengendap dan biaya admin) disertai penjelasan istilah saldo dengan bahasa awam.
- **Fungsionalitas:** Menghitung dan menampilkan saldo yang bisa digunakan saat halaman terbuka; teks bantu yang membedakan "Total Saldo" dan "Saldo yang bisa digunakan"; menampilkan saldo minimal dan biaya admin; tautan ke Pusat Bantuan untuk aturan saldo.
- **Kegunaan yang diharapkan:** Pengguna menentukan nominal maksimal tanpa menghitung dan tanpa pindah menu (U4, U5, U7; 5/5 responden Likert pernah mengetik nominal sama dengan Total Saldo).
- **Persyaratan non-fungsional:** Nilai harus akurat dan sesuai saldo di sistem bank; bahasa awam tanpa istilah teknis; tetap terbaca jelas di layar ponsel.

### Fitur 2: Validasi Nominal Sebelum PIN (R4 · Prioritas Tinggi)
- **Deskripsi:** Nominal dibandingkan dengan saldo yang bisa digunakan sebelum layar PIN dibuka.
- **Fungsionalitas:** Bila nominal melebihi batas, tampil peringatan berbahasa awam yang menyebut nominal maksimal, dengan pilihan "Gunakan nominal maksimal" atau "Ubah nominal"; layar PIN tidak dibuka untuk nominal yang pasti gagal; validasi tetap diulang di sisi server saat transaksi diproses.
- **Kegunaan yang diharapkan:** Top-up tidak gagal setelah PIN. Pada contoh BNI Wondr (Worksheet 3), tombol "Lanjut" tetap aktif dan error baru muncul setelah PIN.
- **Persyaratan non-fungsional:** Peringatan muncul seketika; nominal yang valid tidak boleh terblokir; validasi sisi server wajib sebagai pengaman.

### Fitur 3: Layar Top-up Gagal yang Informatif (R5 Tinggi, R6 Sedang, R7 Rendah)
- **Deskripsi:** Layar gagal memberi kepastian status dana, penyebab, dan langkah berikutnya.
- **Fungsionalitas:** Menampilkan status dana (terpotong atau tidak) dari pengecekan sistem bank; penyebab berbahasa awam; nominal maksimal yang diperbolehkan; tombol "Coba lagi dengan nominal maksimal" yang mempertahankan data tujuan; estimasi waktu penyelesaian dan langkah berikutnya; pintasan Cek Mutasi (sudah ada) dan Hubungi Layanan Pelanggan.
- **Kegunaan yang diharapkan:** Mengurangi cemas saldo terpotong (4 dari 8 responden cemas atau panik) dan kebutuhan mengecek mutasi berulang atau menebak nominal pengganti.
- **Persyaratan non-fungsional:** Status dana terbaca langsung tanpa membuka mutasi; bila status belum dapat dipastikan, layar tidak menyatakan dana aman dan menampilkan status "sedang dicek" [USULAN]; status tidak hanya dibedakan dengan warna.

### Fitur 4: Pengisian Nominal Cepat (R3 · Prioritas Sedang)
- **Deskripsi:** Pintasan untuk mengisi nominal tanpa menghitung.
- **Fungsionalitas:** Tombol "Gunakan maksimal" yang mengisi nominal maksimal dengan satu ketukan, dan pilihan nominal rekomendasi.
- **Kegunaan yang diharapkan:** Mengisi nominal dengan cepat tanpa takut melebihi batas (diminta U5 dan U2; U1 membutuhkan informasi ini meski belum pernah gagal).
- **Persyaratan non-fungsional:** Nominal rekomendasi tidak pernah melebihi batas yang diperbolehkan.

### Fitur 5: Konsistensi Informasi di Semua Jalur Top-up (R8 · Prioritas Sedang)
- **Deskripsi:** Komponen informasi saldo dan batas nominal yang sama dipakai di menu e-wallet dan BCA Virtual Account.
- **Fungsionalitas:** Satu komponen bersama untuk informasi saldo dan batas nominal; Pusat Bantuan memuat aturan saldo minimum dan biaya admin.
- **Kegunaan yang diharapkan:** Pengalaman yang konsisten di semua jalur top-up (jawaban responden berbeda: U3, U4, U7 melihat saldo, U5 dan U6 tidak).
- **Persyaratan non-fungsional:** Konsistensi tampilan antarjalur; perbedaan antarjalur masih perlu diverifikasi langsung pada aplikasi.

## 4. User Flow and Design
**Alur pengguna:** Urutan: input nominal → validasi sebelum PIN → konfirmasi → PIN → proses. Nominal yang melebihi saldo yang bisa digunakan dialihkan ke peringatan; bila gagal setelah PIN, layar status dana tampil dan pengguna dapat mencoba lagi.

```mermaid
flowchart TD
    A[Beranda] --> B[Pilih e-wallet dan nomor tujuan]
    B --> C[Input nominal]
    C -->|Nominal melebihi batas| D[Peringatan + saran nominal maksimal]
    D -->|Gunakan nominal maksimal / Ubah nominal| C
    C -->|Nominal valid| E[Konfirmasi]
    E --> F[Masukkan PIN]
    F --> G{Hasil}
    G -->|Gagal| H[Layar gagal: status dana, penyebab, nominal maksimal]
    H -->|Coba lagi dengan nominal maksimal| E
    H --> I[Cek Mutasi / Hubungi CS]
    G -->|Berhasil| J[Bukti top-up]
```

**Desain antarmuka pengguna:** Angka pada wireframe hanya ilustrasi. Rp1.215.000 mengacu pada nominal di contoh BNI Wondr (Worksheet 3); saldo minimal Rp50.000 dan biaya admin Rp1.000 adalah contoh, aturan sebenarnya ditetapkan bank.

Wireframe mid-fidelity 8 layar (urutan alur utama):

| | | | |
| --- | --- | --- | --- |
| ![Screen 1](docs/wireframe/screen-1.png) | ![Screen 2](docs/wireframe/screen-2.png) | ![Screen 3](docs/wireframe/screen-3.png) | ![Screen 4](docs/wireframe/screen-4.png) |
| ![Screen 5](docs/wireframe/screen-5.png) | ![Screen 6](docs/wireframe/screen-6.png) | ![Screen 7](docs/wireframe/screen-7.png) | ![Screen 8](docs/wireframe/screen-8.png) |

Layar Mutasi dan Pusat Bantuan ditambahkan pada v0.2.0 dan belum punya gambar wireframe.

## 5. Analytics
**Data yang akan dikumpulkan:** Hasil uji kebergunaan purwarupa: ketepatan jawaban tugas, waktu penyelesaian, jumlah ketukan, penilaian keyakinan dana (skala 1–5), dan catatan observasi; hasil uji skenario nominal (di bawah, tepat pada, dan di atas saldo yang bisa digunakan).

**Alat analitik yang digunakan:** Halaman uji `/uji` pada versi Laravel yang mencatat metrik perilaku otomatis (durasi, ketukan, urutan layar, pilihan di peringatan, hasil top-up) dan kuesioner (pertanyaan per tugas skala 1–5, System Usability Scale, masukan akhir); hasil disimpan di tabel `hasil_uji` dan diekspor ke CSV/rekap PDF.

**Metrik yang diukur** (target disusun sebagai usulan sebelum uji; hasilnya di tabel bawah):
- Minimal 4 dari 5 peserta uji menentukan nominal maksimal dengan benar dalam 10 detik (R1).
- Minimal 4 dari 5 peserta uji dapat menjelaskan perbedaan Total Saldo dan saldo yang bisa digunakan (R2).
- Nominal maksimal terisi dengan satu ketukan dan nominal rekomendasi tidak pernah melebihi batas (R3).
- Pengguna tidak sampai memasukkan PIN untuk nominal yang pasti gagal (R4).
- Minimal 4 dari 5 peserta uji menilai yakin uangnya aman (skala 1–5, nilai 4 atau lebih) pada layar gagal (R5).
- Coba ulang dengan maksimal 2 ketukan tanpa mengetik ulang tujuan top-up (R6).
- Informasi saldo dan batas nominal tampil sama di semua jalur top-up (R8).

**Hasil uji kebergunaan (18 Desember 2026, 9 responden, tanpa moderator):**

| Req | Target | Hasil | Status |
| --- | --- | --- | --- |
| R1 | ≥80% menemukan nominal maksimal dengan benar dalam 10 detik | 4/9 (44%) menjawab Rp1.214.000; median durasi Tugas 1 41,4 detik | Belum tercapai |
| R2 | ≥80% menjelaskan beda Total Saldo dan saldo yang bisa digunakan | 4/9 (44%) jelas; 6/9 (67%) bila jawaban sebagian dihitung | Belum tercapai |
| R3 | Satu ketukan; nominal rekomendasi tidak melebihi batas | Semua pengguna "Gunakan maksimal" mendapat Rp1.214.000; chip tertinggi Rp1.000.000 | Tercapai |
| R4 | Tidak sampai PIN untuk nominal yang pasti gagal | 3 dari 6 yang melihat peringatan memilih "Tetap lanjutkan" dan sampai PIN | Belum tercapai |
| R5 | ≥80% yakin uangnya aman di layar gagal | 4/5 (80%) yang melihat layar gagal; 5/5 menjawab tidak terpotong | Tercapai (n = 5) |
| R6 | Coba ulang ≤2 ketukan tanpa mengetik ulang tujuan | 2 peserta pulih lewat "Coba lagi" dalam 4,8 dan 9,8 detik | Tercapai (n = 2) |
| R8 | Informasi sama di semua jalur | 1 peserta memakai BCA Virtual Account dan mendapat batas yang sama | Sesuai (n = 1) |

Skor SUS rata-rata 76,9 (median 75; rentang 55–100), 6 dari 9 di atas acuan 68. Usulan perbaikan berprioritas tinggi: menghapus "Tetap lanjutkan" dan menonaktifkan Lanjut bila nominal melebihi batas (R4); label nominal maksimal yang tegas dan pemisahan angka saldo minimal dari chip nominal (R1, R3); rincian rumus saldo (R2); serta saldo terkini dan ikon gagal yang tegas di layar gagal (R5–R7).

## 6. Future Work
**Pekerjaan atau fitur masa depan:** Integrasi dengan sistem inti bank dan layanan e-wallet nyata; estimasi waktu penyelesaian sesuai kebijakan bank; notifikasi status top-up; penerapan pola yang sama pada transfer dan pembayaran lain; pengujian A/B; validasi aturan saldo mengendap dengan Product Owner serta tim Risk, Compliance, dan Keamanan bank.

**Alasan dan manfaatnya:** Saat ini di luar batasan purwarupa (data simulasi, tanpa integrasi bank); pengembangan lanjutan membawa fitur ke pengguna nyata dan berpotensi mengurangi aduan top-up gagal ke Layanan Pelanggan.

## Pemangku Kepentingan
**Posisi berkepentingan dan peran:** Perancang (Firman Maulana Bhagaskara): riset, requirement, arsitektur informasi, dan desain; Dosen Pengampu Mata Kuliah Rekayasa Interaksi (UX): membimbing dan menilai; peserta uji (9 responden pengguna mobile banking pada 18 Desember 2026, 8 mahasiswa dan 1 pekerja): menguji purwarupa. Pemangku kepentingan produk (Worksheet 3 dan 8): Nasabah (Core User); Customer Service / Contact Center bank (Secondary User, diuntungkan oleh Fitur 3); Product Owner mobile banking serta tim Risk, Compliance, dan Keamanan (perlu dilibatkan untuk Fitur 1 dan 2).

**Keterangan keterlibatan:** Dosen terlibat melalui bimbingan dan penilaian worksheet; peserta uji dilibatkan setelah purwarupa selesai; pihak bank belum terlibat dalam tugas ini dan perlu dilibatkan bila fitur dikembangkan nyata.

## Risiko dan Kendala
**Risiko yang diperkirakan:** Saldo yang bisa digunakan tidak sesuai dengan sistem bank (mitigasi: ambil dari sistem inti dan validasi ulang di server); status dana ditampilkan aman padahal belum pasti (mitigasi: status "sedang dicek"); aturan saldo mengendap dan biaya admin berbeda antarbank atau produk (mitigasi: nilai dari konfigurasi bank, bukan tertulis tetap); halaman input menjadi padat (mitigasi: teks bantu ringkas dan uji kebergunaan).

**Kendala atau batasan:** Data riset berasal dari 8 mahasiswa sehingga belum dapat digeneralisasi; sebagian target UX belum tercapai pada uji 9 responden tanpa moderator dan hasilnya bersifat indikatif; perbedaan tampilan antarjalur (R8) belum diverifikasi pada aplikasi; estimasi waktu penyelesaian bergantung pada kebijakan bank; purwarupa tanpa integrasi bank; waktu pengerjaan terbatas sehingga uji dilakukan tanpa moderator dengan 9 responden.

## Dokumentasi dan Referensi
Worksheet 3 (User, Stakeholder, 5 asumsi; tangkapan layar BNI Wondr); Worksheet 5 (Interview Record U1–U8, Kuisioner_RI.xlsx, rekap Likert 5 responden); Worksheet 6 (Empathy Map dan Persona); Worksheet 7 (User Journey dan Moment of Truth); Worksheet 8 (Requirement R1–R8 dan User Stories); Worksheet 9 (Information Architecture); Worksheet 12 (Wireframe and Prototype).

## Peninjauan dan Persetujuan
- Nama pemeriksa dan tanggal pemeriksaan: ........................ , ..... / ..... / 2026
- Nama penyetuju dan tanggal persetujuan: ........................ , ..... / ..... / 2026
