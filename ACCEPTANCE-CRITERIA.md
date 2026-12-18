# ACCEPTANCE-CRITERIA

Kriteria penerimaan purwarupa **Top-up E-Wallet Mobile Banking** (versi aplikasi 0.5.0), ditulis per requirement R1-R8.
Dokumen pendamping: [UX-SPEC.md](UX-SPEC.md), [INTERACTION-SPEC.md](INTERACTION-SPEC.md), [DESIGN-SYSTEM.md](DESIGN-SYSTEM.md).

> **Catatan asal dokumen dan arti kolom Hasil.** Disusun pada 18 Desember 2026. Kolom **Hasil** mencatat pemeriksaan fungsional yang saya jalankan sekali pada 18 Desember 2026 dengan membuka `src/index.html` di Chrome headless (lebar 412 px) dan mengikuti langkah pada kolom Cara periksa. Itu **bukan** uji dengan pengguna dan **bukan** rangkaian test otomatis di repositori (sesuai AGENTS.md, test otomatis belum ada). Target yang membutuhkan peserta (waktu, persentase peserta, skala keyakinan) diisi dari **uji kebergunaan 18 Desember 2026** pada versi Laravel 0.7.0 (`/uji`, tanpa moderator, 9 responden); rinciannya di dokumen Pengujian UX (5.3 Analisa Hasil Kuesioner dan 5.4 Analisa UX). Versi Laravel memakai tampilan dan alur yang sama dengan `src/index.html` v0.5.0.

Keterangan Hasil: **Lulus** = perilaku sesuai kriteria pada pemeriksaan di atas atau pada uji kebergunaan; **Tidak lulus** = tidak sesuai; **Belum diuji** = butuh peserta atau alat yang belum dipakai.

Data uji: Total Saldo Rp1.265.000, saldo minimal Rp50.000, biaya admin Rp1.000, **batas Rp1.214.000**.

## R1 · Nominal maksimal terlihat saat mengetik (Prioritas Tinggi)
| ID | Kriteria (Given / When / Then) | Cara periksa | Hasil |
| --- | --- | --- | --- |
| AC-R1.1 | **Given** tujuan dan nomor valid, **when** menekan Lanjut di Pilih E-Wallet, **then** Input Nominal langsung menampilkan Total Saldo `Rp1.265.000` dan Saldo yang bisa digunakan `Rp1.214.000` tanpa tindakan tambahan | Pilih GoPay, isi nomor, Lanjut | Lulus |
| AC-R1.2 | Saldo yang bisa digunakan = Total Saldo - Rp50.000 - Rp1.000 | Hitung dari angka yang tampil | Lulus |
| AC-R1.3 | Minimal 4 dari 5 peserta menyebut nominal maksimal dengan benar dalam 10 detik | Uji kebergunaan (9 responden) | Tidak lulus: 4/9 (44%) menjawab Rp1.214.000; median durasi Tugas 1 41,4 detik. Chip Rp1.000.000 dan angka saldo minimal Rp50.000 terbaca sebagai batas |

## R2 · Arti saldo dipahami (Tinggi)
| ID | Kriteria | Cara periksa | Hasil |
| --- | --- | --- | --- |
| AC-R2.1 | Di bawah kotak saldo ada teks bantu yang membedakan Total Saldo dan saldo yang bisa digunakan, menyebut saldo minimal Rp50.000 dan biaya admin Rp1.000 | Baca layar Input Nominal | Lulus |
| AC-R2.2 | Tautan "Baca aturan lengkap" membuka Pusat Bantuan; tombol kembali mengembalikan ke Input Nominal | Tekan tautan lalu kembali | Lulus |
| AC-R2.3 | Minimal 4 dari 5 peserta dapat menjelaskan beda Total Saldo dan saldo yang bisa digunakan | Uji kebergunaan (9 responden) | Tidak lulus: 4/9 (44%) jelas, 2 sebagian, 3 belum tepat; hanya 1 yang menyebut saldo mengendap dan biaya admin |

## R3 · Isi nominal cepat (Sedang)
| ID | Kriteria | Cara periksa | Hasil |
| --- | --- | --- | --- |
| AC-R3.1 | Satu ketukan pada "Gunakan maksimal" mengisi kolom dengan `1.214.000` | Tekan tombol | Lulus |
| AC-R3.2 | Chip nominal hanya memuat nilai ≤ batas (Rp50.000, Rp100.000, Rp500.000, Rp1.000.000); menekan chip mengisi kolom | Baca dan tekan chip | Lulus |
| AC-R3.3 | Kolom hanya menerima angka dan memberi titik ribuan | Ketik `abc12x3` → `123`; ketik `1215000` → `1.215.000` | Lulus |

## R4 · Peringatan sebelum PIN (Tinggi)
| ID | Kriteria | Cara periksa | Hasil |
| --- | --- | --- | --- |
| AC-R4.1 | **Given** nominal `1.215.000`, **then** hint merah "Melebihi saldo yang bisa digunakan. Maksimal Rp1.214.000." tampil saat mengetik | Ketik nominal | Lulus |
| AC-R4.2 | **When** menekan Lanjut dengan nominal di atas batas, **then** bottom-sheet peringatan muncul dan layar PIN **tidak** terbuka | Tekan Lanjut | Lulus |
| AC-R4.3 | Sheet menyebut nominal yang diisi dan batas; pilihan: "Gunakan nominal maksimal (Rp1.214.000)", "Ubah nominal", "Tetap lanjutkan (tidak disarankan)" | Baca sheet | Lulus |
| AC-R4.4 | "Gunakan nominal maksimal" mengisi `1.214.000` dan menutup sheet; "Ubah nominal" menutup sheet dan memfokuskan kolom nominal; menekan area gelap menutup sheet | Tekan masing-masing | Lulus |
| AC-R4.5 | **Nilai batas:** nominal tepat `1.214.000` tidak memicu sheet dan langsung ke Konfirmasi; `1.214.001` memicu sheet | Ketik kedua nilai, Lanjut | Lulus |
| AC-R4.6 | Nominal 0 atau kosong: tombol Lanjut nonaktif | Kosongkan; ketik `0` | Lulus |
| AC-R4.7 | Pengguna tidak sampai memasukkan PIN untuk nominal yang pasti gagal | Uji kebergunaan (9 responden) | Tidak lulus: 3 dari 6 yang melihat peringatan memilih "Tetap lanjutkan" pada pertemuan pertama dan sampai PIN (UX-SPEC bagian 9, #1) |

## R5 · Kepastian status dana saat gagal (Tinggi)
| ID | Kriteria | Cara periksa | Hasil |
| --- | --- | --- | --- |
| AC-R5.1 | Layar Gagal menampilkan banner "Status dana: uang Anda tidak terpotong" di posisi paling atas, dengan ikon dan teks | Pilih "Tetap lanjutkan" dengan `1.215.000`, lanjut PIN | Lulus |
| AC-R5.2 | Ada kartu Penyebab berbahasa awam dan nominal maksimal `Rp1.214.000` | Baca layar | Lulus |
| AC-R5.3 | Total Saldo di Beranda tetap `Rp1.265.000` setelah alur gagal dan setelah alur berhasil (simulasi tidak mengubah saldo) | Selesaikan alur gagal lalu berhasil, tekan Selesai, baca Beranda | Lulus |
| AC-R5.4 | Minimal 4 dari 5 peserta menilai yakin uangnya aman (skala 1-5, ≥ 4) | Uji kebergunaan (5 yang melihat layar gagal) | Lulus: 4/5 (80%) menilai 4–5; 5/5 menjawab tidak terpotong |
| AC-R5.5 | Bila status belum pasti, layar menampilkan "sedang dicek" (usulan PRD) | - | Tidak lulus: belum ada; layar selalu menyatakan dana tidak terpotong (UX-SPEC bagian 9, #2) |

## R6 · Coba lagi tanpa mengetik ulang (Sedang)
| ID | Kriteria | Cara periksa | Hasil |
| --- | --- | --- | --- |
| AC-R6.1 | Tombol "Coba lagi dengan nominal maksimal (Rp1.214.000)" membuka Konfirmasi dengan tujuan, nomor, dan nominal `Rp1.214.000` | Tekan tombol | Lulus |
| AC-R6.2 | Dari Konfirmasi, PIN 6 digit mengarah ke layar Berhasil dengan sisa saldo `Rp50.000` | Lanjutkan | Lulus |
| AC-R6.3 | Ulang dalam maksimal 2 ketukan (Coba lagi, lalu Konfirmasi) sampai layar PIN, tanpa mengetik tujuan | Hitung ketukan | Lulus |

## R7 · Langkah berikutnya (Rendah)
| ID | Kriteria | Cara periksa | Hasil |
| --- | --- | --- | --- |
| AC-R7.1 | Layar Gagal memuat "Langkah berikutnya" dan estimasi pengembalian dana yang ditandai contoh | Baca layar | Lulus |
| AC-R7.2 | "Cek Mutasi" membuka Mutasi yang memuat transaksi gagal berstatus "Gagal, dana tidak terpotong"; kembali ke layar Gagal | Tekan lalu kembali | Lulus |
| AC-R7.3 | "Hubungi CS" membuka Pusat Bantuan; kembali ke layar Gagal | Tekan lalu kembali | Lulus |
| AC-R7.4 | Mutasi kosong menampilkan empty state "Belum ada transaksi top-up." | Buka Mutasi pada muat pertama | Lulus |

## R8 · Konsisten di semua jalur (Sedang)
| ID | Kriteria | Cara periksa | Hasil |
| --- | --- | --- | --- |
| AC-R8.1 | Jalur "Atau top-up via BCA Virtual Account" memakai Input Nominal yang sama, menampilkan Saldo yang bisa digunakan `Rp1.214.000` | Tekan jalur VA, isi nomor, Lanjut | Lulus |
| AC-R8.2 | Label nomor berubah menjadi "Nomor Virtual Account"; tombol menjadi "Kembali ke e-wallet" | Tekan jalur VA | Lulus |
| AC-R8.3 | Saat kembali ke Pilih E-Wallet, daftar e-wallet tampil lagi | Masuk VA, kembali, buka lagi | Tidak lulus: mode VA bertahan (UX-SPEC bagian 9, #4) |

## Lintas-fitur
| ID | Kriteria | Cara periksa | Hasil |
| --- | --- | --- | --- |
| AC-X.1 | Alur utama Beranda → Pilih → Input → Konfirmasi → PIN → Berhasil selesai tanpa error di console | Jalankan alur; baca console | Lulus (0 error) |
| AC-X.2 | Top-up dengan nominal ≤ batas langsung berhasil pada percobaan pertama | Alur utama dengan `1.214.000` | Lulus |
| AC-X.3 | Tombol di luar alur (Transfer, QRIS, Tagihan, Profil, Simpan bukti, Hubungi Layanan Pelanggan) hanya menampilkan pesan singkat | Tekan | Lulus (Transfer diperiksa langsung; lainnya dari kode) |
| AC-X.4 | `?uji` menyembunyikan catatan alur; `?uji&gagal` langsung membuka layar Gagal | Buka kedua alamat | Lulus |
| AC-X.5 | Mode gelap mengikuti preferensi sistem | Emulasi `prefers-color-scheme: dark` | Lulus (token gelap terpasang) |
| AC-X.6 | Animasi dimatikan bila `prefers-reduced-motion` | Emulasi preferensi | Lulus |
| AC-X.7 | Tanpa permintaan jaringan, font, atau skrip pihak ketiga | Baca kode sumber | Lulus |
| AC-X.8 | Target sentuh ≥ 44 px: tombol kembali 44 px, tombol utama 48 px | Ukur elemen | Lulus untuk keduanya |
| AC-X.9 | Target sentuh ≥ 44 px untuk **chip nominal** | Ukur elemen | Tidak lulus: tinggi 38 px |
| AC-X.10 | Teks sekunder pada kotak `.soft` mode terang berkontras ≥ 4,5 | Hitung kontras | Tidak lulus: 4,34 (DESIGN-SYSTEM bagian 2) |

## Ringkasan pemeriksaan
Pemeriksaan fungsional 18 Desember 2026 ditambah uji kebergunaan 18 Desember 2026. Dari 41 kriteria: **34 lulus**, **7 tidak lulus** (AC-R1.3, AC-R2.3, AC-R4.7, AC-R5.5, AC-R8.3, AC-X.9, AC-X.10), dan **0 belum diuji**. Kriteria yang tidak lulus dicatat sebagai kesenjangan di [UX-SPEC.md](UX-SPEC.md) bagian 9 dan menjadi bahan perbaikan versi berikutnya.
