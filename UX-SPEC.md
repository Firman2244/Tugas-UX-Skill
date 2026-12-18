# UX-SPEC

Spesifikasi UX purwarupa **Top-up E-Wallet Mobile Banking** (versi aplikasi 0.5.0; versi Laravel 0.6.0–0.7.0 memakai tampilan dan alur yang sama).
Dokumen pendamping: [INTERACTION-SPEC.md](INTERACTION-SPEC.md), [DESIGN-SYSTEM.md](DESIGN-SYSTEM.md), [ACCEPTANCE-CRITERIA.md](ACCEPTANCE-CRITERIA.md). Sumber kebenaran fitur tetap PRD di [README.md](README.md).

> **Catatan asal dokumen.** Dokumen ini disusun pada 18 Desember 2026, setelah purwarupa v0.5.0 ada. Isinya diturunkan dari `src/index.html`, `README.md` (PRD), `CHANGELOG.md`, dan `skills/ux-skill/references/project-context.md`. Dokumen ini mendeskripsikan apa yang dibangun; ia tidak ada lebih dulu dari purwarupa. Semua angka adalah data simulasi.

## 1. Ringkasan
| | |
| --- | --- |
| Produk | Fitur top-up e-wallet dari rekening bank di aplikasi mobile banking |
| Persona | Farrel Abimanyu, mahasiswa 19-22 tahun |
| Masalah | Halaman input nominal tidak menampilkan saldo yang bisa digunakan, sehingga nominal ditebak dan top-up bisa gagal setelah PIN; saat gagal, pengguna cemas saldo terpotong |
| Moment of truth | (1) saat mengetik nominal, (2) saat top-up gagal |
| Prinsip | Cegah dulu, pulihkan kemudian; bahasa awam; satu tujuan dan satu tombol utama per layar |
| Batasan data | Riset dari 8 mahasiswa (U1-U8) dan 5 responden Likert; belum dapat digeneralisasi. Target UX adalah usulan |

## 2. Keterlacakan: requirement → layar → komponen
ID layar mengikuti atribut `id` pada `src/index.html`.

| Req | Kebutuhan | Layar | Komponen / elemen | Perilaku yang memenuhi |
| --- | --- | --- | --- | --- |
| R1 | Tahu nominal maksimal saat mengetik | `s3` Input Nominal | Kotak "Saldo yang bisa digunakan" (`#use`) | Nilai tampil begitu layar terbuka: Total Saldo - Rp50.000 - Rp1.000 = Rp1.214.000 |
| R2 | Paham arti saldo, saldo minimal, biaya admin | `s3`, `s9` | Teks bantu di bawah kotak saldo; tautan "Baca aturan lengkap"; kartu aturan di Pusat Bantuan | Menjelaskan Total Saldo vs saldo yang bisa digunakan dengan bahasa awam |
| R3 | Isi nominal cepat tanpa takut melebihi batas | `s3` | Tombol "Gunakan maksimal" (`#mx`); chip nominal (`#rec`) | Satu ketukan mengisi Rp1.214.000; chip hanya memuat nilai yang tidak melebihi batas (Rp50.000, Rp100.000, Rp500.000, Rp1.000.000) |
| R4 | Diperingatkan sebelum PIN | `s3` | Hint validasi (`#hint`); bottom-sheet peringatan (`#warn`) | Nominal di atas batas memunculkan peringatan; layar PIN tidak terbuka dari tombol Lanjut |
| R5 | Kepastian status dana dan penyebab saat gagal | `s6` Top-up Gagal | Banner status (`.st.ok`); kartu Penyebab; nominal maksimal (`#fMax`) | Banner "Status dana: uang Anda tidak terpotong" paling atas; penyebab dalam bahasa awam |
| R6 | Coba lagi tanpa menebak dan tanpa mengetik ulang | `s6` → `s4` | Tombol `#retry` | Mengisi nominal maksimal dan membuka Konfirmasi dengan tujuan dan nomor tetap |
| R7 | Tahu langkah berikutnya dan lama menunggu | `s6`, `s8`, `s9` | Teks "Langkah berikutnya"; tombol Cek Mutasi; tombol Hubungi CS | Estimasi "paling lama 1x24 jam" ditandai contoh; Mutasi memuat riwayat sesi |
| R8 | Pengalaman konsisten di semua jalur top-up | `s2`, `s3` | Tombol "Atau top-up via BCA Virtual Account" (`#va`) | Jalur e-wallet dan Virtual Account memakai layar `s3` yang sama, sehingga informasi saldo dan batas identik |

## 3. Inventaris layar
| ID | Layar | Tujuan | Tombol utama | Keadaan khusus |
| --- | --- | --- | --- | --- |
| `s1` | Beranda | Titik awal; lihat Total Saldo; masuk ke Top-up | Top-up E-Wallet | Transfer, QRIS, Tagihan, Profil menampilkan toast "Di luar alur prototipe" |
| `s2` | Pilih E-Wallet | Pilih tujuan dan isi nomor | Lanjut (nonaktif sampai tujuan dan nomor valid) | Mode Virtual Account; kotak "Tujuan terakhir" berisi empty state |
| `s3` | Input Nominal | Isi nominal dengan informasi batas | Lanjut (nonaktif bila nominal kosong) | Hint error bila melebihi batas; bottom-sheet peringatan |
| `s4` | Konfirmasi | Tinjau tujuan, nominal, biaya, sisa saldo | Konfirmasi & Masukkan PIN | "Saldo tidak mencukupi" pada Perkiraan sisa saldo bila nominal di atas batas |
| `s5` | Masukkan PIN | Otorisasi | (keypad) | 6 titik indikator; masuk otomatis pada digit ke-6 |
| `s0` | Memproses | Umpan balik proses | - | Spinner dengan label "Memproses" |
| `s6` | Top-up Gagal | Kepastian dana dan pemulihan | Coba lagi dengan nominal maksimal | Cek Mutasi, Hubungi CS |
| `s7` | Top-up Berhasil | Bukti | Selesai | Simpan bukti (toast simulasi) |
| `s8` | Mutasi | Riwayat top-up selama sesi | (tombol kembali) | **Empty state** bila belum ada transaksi |
| `s9` | Pusat Bantuan | Aturan saldo minimum dan biaya admin | Hubungi Layanan Pelanggan (toast simulasi) | - |

Wireframe mid-fidelity 8 layar ada di [docs/wireframe](docs/wireframe) (Beranda sampai Berhasil). Layar Mutasi (`s8`) dan Pusat Bantuan (`s9`) ditambahkan pada v0.2.0 dan belum punya wireframe.

## 4. Arsitektur informasi
```
[Beranda]
├── Top-up E-Wallet → Pilih E-Wallet → Input Nominal → Konfirmasi → PIN → (Memproses) → Berhasil | Gagal
├── Mutasi          (bottom navigation; juga dari layar Gagal)
└── Bantuan         (bottom navigation; juga dari layar Gagal dan Input Nominal)
```
Alur top-up berurutan dan diberi indikator "Langkah 1 dari 4" sampai "Langkah 4 dari 4" (Pilih E-Wallet, Input Nominal, Konfirmasi, PIN). Menu utama bottom navigation: 3 (Beranda, Mutasi, Bantuan), sesuai batas UX Skill. Informasi batas nominal berada **langsung** di Input Nominal, bukan hanya di Bantuan.

## 5. Alur pengguna
```mermaid
flowchart TD
    A[Beranda] --> B[Pilih E-Wallet atau Virtual Account]
    B --> C[Input Nominal: saldo yang bisa digunakan tampil]
    C -->|Nominal sampai batas| E[Konfirmasi]
    C -->|Nominal melebihi batas| D[Peringatan sebelum PIN]
    D -->|Gunakan nominal maksimal| C
    D -->|Ubah nominal| C
    D -->|Tetap lanjutkan| E
    E --> F[PIN]
    F --> G[Memproses]
    G -->|Nominal sampai batas| J[Berhasil]
    G -->|Nominal melebihi batas| H[Gagal: dana tidak terpotong]
    H -->|Coba lagi dengan nominal maksimal| E
    H --> I[Mutasi / Bantuan]
```
Jalur sukses: A → B → C → E → F → G → J. Jalur pencegahan: C → D. Jalur pemulihan: H → E.

## 6. Keadaan layar (state)
| Keadaan | Di mana | Perilaku |
| --- | --- | --- |
| Kosong | Mutasi; "Tujuan terakhir" di Pilih E-Wallet | Teks penjelasan, bukan area kosong |
| Memuat | Setelah PIN | Layar Memproses, ±1,3 detik |
| Error (pencegahan) | Input Nominal | Hint merah "Melebihi saldo yang bisa digunakan. Maksimal Rp1.214.000." dan bottom-sheet saat Lanjut |
| Error (hasil) | Top-up Gagal | Banner status dana, penyebab, langkah berikutnya |
| Nonaktif | Lanjut di Pilih E-Wallet dan Input Nominal | Tombol redup, tidak dapat ditekan |
| Sukses | Top-up Berhasil | Tanda centang besar, banner, ringkasan |

## 7. Konten dan bahasa
- Bahasa Indonesia, bahasa awam; format uang `Rp1.214.000`.
- Istilah tetap: **Total Saldo** (seluruh uang di rekening) dan **Saldo yang bisa digunakan** (Total Saldo - saldo minimal - biaya admin). Kedua istilah tidak boleh ditukar.
- Status tidak hanya dengan warna: setiap status memuat ikon bulat dan teks.
- Nada pesan error: sebut penyebab dan solusi, bukan kode atau istilah teknis.

## 8. Target UX dan hasil uji
Target mengikuti PRD bagian 5 (Analytics) dan disusun sebagai usulan sebelum uji. Hasil berasal dari uji kebergunaan 18 Desember 2026 (versi Laravel 0.7.0, `/uji`, tanpa moderator, 9 responden); rinciannya di dokumen Pengujian UX.

| Req | Target | Hasil uji | Status |
| --- | --- | --- | --- |
| R1 | Minimal 4 dari 5 peserta menemukan nominal maksimal dengan benar dalam 10 detik | 4/9 (44%); median durasi Tugas 1 41,4 detik | Belum tercapai |
| R2 | Minimal 4 dari 5 peserta dapat menjelaskan beda Total Saldo dan saldo yang bisa digunakan | 4/9 (44%) jelas | Belum tercapai |
| R3 | Nominal maksimal terisi dengan satu ketukan; chip tidak pernah melebihi batas | Semua pengguna "Gunakan maksimal" mendapat Rp1.214.000 | Tercapai |
| R4 | Pengguna tidak sampai memasukkan PIN untuk nominal yang pasti gagal | 3 dari 6 yang melihat peringatan sampai PIN | Belum tercapai |
| R5 | Minimal 4 dari 5 peserta menilai yakin uangnya aman (skala 1-5, nilai 4 atau lebih) | 4/5 yang melihat layar gagal | Tercapai (n = 5) |
| R6 | Coba ulang dengan maksimal 2 ketukan tanpa mengetik ulang tujuan | 2 peserta pulih dalam 4,8 dan 9,8 detik | Tercapai (n = 2) |
| R8 | Informasi saldo dan batas tampil sama di semua jalur | 1 peserta lewat BCA Virtual Account mendapat batas yang sama | Sesuai (n = 1) |

Skor SUS rata-rata 76,9 (median 75).

## 9. Keterbatasan dan kesenjangan yang diketahui
Nomor 1-6 dicatat dari pemeriksaan kode dan browser pada 18 Desember 2026; nomor 7-10 dari uji kebergunaan 18 Desember 2026.

| # | Temuan | Dampak | Req terkait |
| --- | --- | --- | --- |
| 1 | Jalur "Tetap lanjutkan" membuka Konfirmasi dengan teks "Saldo tidak mencukupi" tetapi tombol menuju PIN tetap aktif | Pengguna masih dapat memasukkan PIN untuk transaksi yang pasti gagal (sengaja, untuk menguji alur pemulihan). Uji memastikan dampaknya: 3 dari 6 peserta yang melihat peringatan memilih "Tetap lanjutkan". Usulan: hapus opsi ini dan nonaktifkan Lanjut bila nominal melebihi batas | R4 |
| 2 | Layar Gagal menyatakan "uang Anda tidak terpotong" secara pasti; PRD mengusulkan status "sedang dicek" bila belum pasti | Pada produk nyata, status tidak boleh dinyatakan pasti tanpa verifikasi sistem bank | R5 |
| 3 | Chip nominal setinggi 38 px | Di bawah target sentuh 44 px pada AGENTS.md | R3 |
| 4 | Mode Virtual Account bertahan saat pengguna kembali ke Pilih E-Wallet | Pengguna dapat melihat daftar e-wallet tersembunyi sampai menekan "Kembali ke e-wallet" | R8 |
| 5 | Total Saldo tidak berkurang setelah top-up berhasil | Simulasi; hanya "Sisa saldo" di layar hasil yang dihitung | - |
| 6 | Mutasi dan Pusat Bantuan belum punya wireframe | Dokumentasi desain tidak lengkap | R7 |
| 7 | Nominal maksimal tidak ditemukan atau tertukar: chip Rp1.000.000 dikira batas (2 peserta), angka Rp50.000 (saldo minimal dan chip pertama) dikira nominal terbesar (2 peserta) | R1 tidak tercapai (4/9) | R1, R3 |
| 8 | Teks bantu arti saldo jarang dibaca sampai habis; hanya 1 peserta menyebut saldo mengendap dan biaya admin | R2 tidak tercapai (4/9) | R2 |
| 9 | Banner "uang Anda tidak terpotong" di layar Gagal memakai warna hijau dan ikon ✓ yang sama dengan banner Top-up Berhasil, sehingga terbaca seperti tanda berhasil (1 peserta meminta warna merah dan tanda silang) | Status gagal kurang tegas | R5 |
| 10 | Setelah gagal, 3 dari 5 peserta berhenti sebelum top-up berhasil (2 di layar Gagal, 1 di Konfirmasi) | Pemulihan belum selalu tuntas | R6, R7 |
