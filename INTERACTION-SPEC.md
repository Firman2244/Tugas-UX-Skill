# INTERACTION-SPEC

Spesifikasi interaksi purwarupa **Top-up E-Wallet Mobile Banking** (versi aplikasi 0.5.0).
Dokumen pendamping: [UX-SPEC.md](UX-SPEC.md), [DESIGN-SYSTEM.md](DESIGN-SYSTEM.md), [ACCEPTANCE-CRITERIA.md](ACCEPTANCE-CRITERIA.md).

> **Catatan asal dokumen.** Disusun pada 18 Desember 2026 dari `src/index.html` v0.5.0 dan diperiksa dengan menjalankan purwarupa di Chrome headless. Dokumen ini mendeskripsikan perilaku yang ada, bukan rancangan awal.

## 1. Data dan aturan
| Nama | Nilai | Keterangan |
| --- | --- | --- |
| `TOT` | Rp1.265.000 | Total Saldo (simulasi) |
| Saldo minimal | Rp50.000 | Harus tersisa di rekening (contoh) |
| Biaya admin | Rp1.000 | Per top-up (contoh) |
| `MX` | Rp1.214.000 | Saldo yang bisa digunakan = `TOT` - 50.000 - 1.000 |
| Total dipotong | nominal + Rp1.000 | Ditampilkan di Konfirmasi |
| Sisa saldo | `TOT` - nominal - 1.000 | Di Konfirmasi dan layar Berhasil |
| No. referensi | `TU2611230001` | Tetap (simulasi) |

Aturan hasil: top-up **berhasil** bila nominal ≤ `MX`; **gagal** bila nominal > `MX` (hanya dapat tercapai lewat "Tetap lanjutkan").

## 2. State aplikasi
Objek `S` di JavaScript: `w` (tujuan terpilih), `a` (nominal), `tot`, `mx`, `pin` (digit yang dimasukkan), `hist` (riwayat sesi), `va` (mode Virtual Account), `from` (layar asal untuk tombol kembali Mutasi/Bantuan). Tidak ada penyimpanan permanen; muat ulang halaman mengosongkan semuanya.

## 3. Interaksi per layar
### Beranda (`s1`)
| Pemicu | Respons |
| --- | --- |
| Muat halaman | Tampil Total Saldo `Rp1.265.000` |
| Tekan Top-up E-Wallet | Buka Pilih E-Wallet |
| Tekan Mutasi / Bantuan (bottom nav) | Buka layar terkait; simpan layar asal |
| Tekan Transfer, QRIS, Tagihan, Profil | Toast "Di luar alur prototipe" atau teks terkait (±2,2 detik) |

### Pilih E-Wallet (`s2`)
| Pemicu | Respons |
| --- | --- |
| Tekan GoPay / OVO / DANA / ShopeePay | Chip terpilih (`.on`); tujuan tersimpan di `S.w` |
| Ketik nomor | Tombol Lanjut aktif bila ada tujuan **dan** nomor memuat minimal 8 digit angka |
| Tekan "Atau top-up via BCA Virtual Account" | Daftar e-wallet disembunyikan; label menjadi "Nomor Virtual Account"; tombol menjadi "Kembali ke e-wallet"; tujuan = "BCA Virtual Account" |
| Tekan Lanjut | Buka Input Nominal |
| Tekan kembali | Buka Beranda |

### Input Nominal (`s3`)
| Pemicu | Respons |
| --- | --- |
| Layar terbuka | Judul "Top-up {tujuan}"; Total Saldo dan Saldo yang bisa digunakan terisi; chip nominal dibangun hanya dari nilai ≤ `MX`; kolom nominal menampilkan nominal sebelumnya (kosong bila 0) |
| Ketik angka | Karakter non-angka dibuang; nominal diformat titik ribuan; hint diperbarui langsung |
| Nominal kosong | Hint "Isi nominal atau pilih di bawah."; tombol Lanjut nonaktif |
| Nominal ≤ `MX` | Hint "Nominal dapat diproses."; Lanjut aktif |
| Nominal > `MX` | Hint merah "Melebihi saldo yang bisa digunakan. Maksimal Rp1.214.000."; Lanjut tetap aktif |
| Tekan "Gunakan maksimal" | Kolom terisi `1.214.000` |
| Tekan chip nominal | Kolom terisi nilai chip; chip yang cocok diberi tanda `.on` |
| Tekan "Baca aturan lengkap" | Buka Pusat Bantuan; tombol kembali di sana kembali ke Input Nominal |
| Tekan Lanjut, nominal ≤ `MX` | Buka Konfirmasi |
| Tekan Lanjut, nominal > `MX` | Tampil dim + bottom-sheet peringatan; **layar PIN tidak dibuka** |

Bottom-sheet peringatan (`role="alertdialog"`):
| Tombol | Respons |
| --- | --- |
| Gunakan nominal maksimal (Rp1.214.000) | Tutup sheet; kolom terisi `1.214.000` |
| Ubah nominal | Tutup sheet; fokus pindah ke kolom nominal |
| Tetap lanjutkan (tidak disarankan) | Tutup sheet; buka Konfirmasi dengan nominal tetap |
| Tekan area gelap (dim) | Tutup sheet tanpa perubahan |

### Konfirmasi (`s4`)
| Pemicu | Respons |
| --- | --- |
| Layar terbuka | Tujuan, Nomor, Nominal, Biaya admin, Total dipotong, Perkiraan sisa saldo; bila nominal > `MX`, sisa saldo menampilkan "Saldo tidak mencukupi" |
| Tekan "Konfirmasi & Masukkan PIN" | Buka PIN |
| Tekan kembali | Buka Input Nominal (nominal dipertahankan) |

### PIN (`s5`)
| Pemicu | Respons |
| --- | --- |
| Layar terbuka | PIN dikosongkan; 6 titik kosong |
| Tekan angka | Satu titik terisi; maksimal 6 digit |
| Tekan ⌫ | Hapus satu digit |
| Digit ke-6 terisi | Setelah ±0,2 detik, buka Memproses |
| Catatan | Purwarupa menerima 6 digit apa saja |

### Memproses (`s0`) dan hasil
| Kondisi | Respons |
| --- | --- |
| Setelah ±1,3 detik, nominal ≤ `MX` | Catat di riwayat sebagai Berhasil; buka Berhasil |
| Setelah ±1,3 detik, nominal > `MX` | Catat di riwayat sebagai "Gagal, dana tidak terpotong"; buka Gagal |

### Top-up Gagal (`s6`)
| Pemicu | Respons |
| --- | --- |
| Layar terbuka | Banner "Status dana: uang Anda tidak terpotong"; penyebab; nominal maksimal `Rp1.214.000`; tombol "Coba lagi dengan nominal maksimal (Rp1.214.000)" |
| Tekan Coba lagi | Nominal diset `MX`; buka Konfirmasi dengan tujuan dan nomor yang sama |
| Tekan Cek Mutasi / Hubungi CS | Buka Mutasi / Pusat Bantuan; tombol kembali mengembalikan ke layar Gagal |

### Top-up Berhasil (`s7`)
| Pemicu | Respons |
| --- | --- |
| Layar terbuka | Tujuan, nominal, sisa saldo, nomor referensi |
| Tekan Simpan bukti | Toast "Bukti disimpan (simulasi)" |
| Tekan Selesai | Reset nominal; saldo kembali ke nilai awal; buka Beranda |

### Mutasi (`s8`) dan Pusat Bantuan (`s9`)
| Pemicu | Respons |
| --- | --- |
| Buka Mutasi | Daftar transaksi sesi, terbaru di atas; tiap baris memuat status berikon. Bila kosong: "Belum ada transaksi top-up." |
| Tombol kembali | Kembali ke layar asal (`S.from`), bukan selalu Beranda |
| Hubungi Layanan Pelanggan | Toast simulasi |

## 4. Parameter URL (untuk uji kebergunaan)
| Parameter | Efek |
| --- | --- |
| `?uji` | Menyembunyikan catatan alur di atas bingkai ponsel agar peserta tidak melihat skenario |
| `?uji&gagal` | Seperti `?uji` dan langsung membuka layar Top-up Gagal (GoPay, Rp1.215.000), dengan satu entri gagal di Mutasi |

## 5. Waktu dan gerak
| Hal | Nilai |
| --- | --- |
| Transisi layar | 0,22 detik (geser + pudar) |
| Bottom-sheet | 0,25 detik |
| Tanda centang Berhasil | 0,45 detik |
| Toast | Tampil ±2,2 detik |
| Memproses | ±1,3 detik |
| Jam status bar | Diperbarui tiap 30 detik |
| `prefers-reduced-motion` | Semua animasi dan transisi dimatikan |

## 6. Aksesibilitas interaksi
- Hint validasi memakai `aria-live="polite"`; bottom-sheet memakai `role="alertdialog"`; banner status memakai `role="status"`; indikator langkah memakai `role="img"` dengan label "Langkah n dari 4"; ikon dekoratif `aria-hidden`.
- Fokus keyboard terlihat (outline 3 px).
- Tombol kembali 44 x 44 px; tombol utama 48 px. Pengecualian: chip nominal 38 px (lihat UX-SPEC bagian 9).

## 7. Di luar cakupan
Transfer, QRIS, Tagihan, Profil, Simpan bukti, dan Hubungi Layanan Pelanggan hanya menampilkan pesan simulasi. Tidak ada jaringan, penyimpanan, atau autentikasi nyata.

## 8. Versi Laravel (v0.6.0)
Folder `Laravel/UXSkill/` menjalankan tampilan dan alur yang sama dengan bagian 3, dengan perbedaan berikut.

| Hal | `src/index.html` | `Laravel/UXSkill/` |
| --- | --- | --- |
| Sumber data saldo, biaya, tujuan | Konstanta di JavaScript | Tabel `rekening` dan `tujuan_topup` |
| Proses setelah PIN | Diputuskan di browser | `POST /topup`; server memvalidasi ulang nominal (gagal bila > saldo yang bisa digunakan) |
| Riwayat / Mutasi | Memori browser, hilang saat dimuat ulang | Tabel `transaksi_topup`; layar Mutasi memanggil `GET /transaksi` |
| Nomor referensi | Tetap `TU2611230001` | Dibuat server: `TU` + tanggal + nomor urut |
| Gagal kirim ke server | - | Kembali ke Konfirmasi dengan toast "Top-up tidak terkirim" |
| Muat Mutasi | - | Teks "Memuat riwayat…", lalu daftar atau empty state; bila gagal, "Riwayat tidak dapat dimuat" |

Validasi server menolak permintaan dengan tujuan yang tidak terdaftar, nomor tujuan bukan 8-20 digit, nominal kurang dari 1, atau PIN bukan 6 digit (HTTP 422).

## 9. Halaman uji kebergunaan `/uji` (v0.7.0)
Halaman ini memakai purwarupa yang sama dengan `/` dan menambah panel uji di atasnya. Setiap kunjungan mendapat kode sesi unik.

| Langkah | Tampilan | Perilaku |
| --- | --- | --- |
| Pembuka | Layar penuh | Penjelasan, batasan fitur, tombol Mulai |
| Profil | Layar penuh | 7 pertanyaan; pertanyaan wajib yang kosong diberi tanda merah |
| Kartu tugas | Layar penuh | Instruksi netral; tombol "Mulai tugas" mengatur ulang purwarupa ke Beranda |
| Mengerjakan tugas | Purwarupa + bilah atas | Bilah berisi "Lihat tugas", "Menyerah", "Selesai"; ketukan di dalam ponsel dan perpindahan layar dicatat |
| Pertanyaan tugas | Layar penuh | 4-5 pertanyaan per tugas |
| SUS + masukan | Layar penuh | 10 butir skala 1-5 dan 3 isian bebas |
| Kirim | Layar penuh | `POST /uji`; bila gagal, tombol berubah menjadi "Kirim ulang" |

Tugas: (1) top-up GoPay sebesar mungkin sampai Konfirmasi (berhasil bila Konfirmasi berisi GoPay dan nominal = saldo yang bisa digunakan); (2) top-up OVO Rp1.215.000 (berhasil bila peringatan muncul dan layar PIN tidak dibuka); (3) top-up OVO Rp1.215.000 apa adanya, memastikan status dana, lalu menyelesaikan top-up (berhasil bila layar gagal muncul lalu top-up berhasil).

Transaksi selama sesi disimpan dengan `kode_sesi`; layar Mutasi di halaman `/uji` hanya menampilkan transaksi sesi itu. Hasil diekspor lewat `/uji/hasil.csv` (dan `?key=` bila `UJI_KEY` diisi).
