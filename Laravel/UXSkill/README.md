# Top-up E-Wallet (PRD + UX Skill) - versi Laravel

Versi Laravel dari purwarupa `src/index.html` v0.5.0. Tampilan dan alur sama; bedanya, data rekening, tujuan top-up (e-wallet dan BCA Virtual Account), dan riwayat transaksi disimpan di database MySQL, top-up diproses di server, dan layar Mutasi membaca riwayat dari database.

> Semua data adalah simulasi (tanpa integrasi bank). Saldo minimal dan biaya admin hanya contoh.

## Teknologi
- Laravel 13 (PHP 8.3)
- MySQL (Laragon)
- Blade, CSS dan JavaScript murni (tanpa Vite/NPM)

## Struktur yang ditambahkan
| Berkas | Isi | Requirement |
| --- | --- | --- |
| `database/migrations/2026_12_18_000001_create_rekening_table.php` | Tabel `rekening`: total saldo, saldo minimal, biaya admin | R1, R2 |
| `database/migrations/2026_12_18_000002_create_tujuan_topup_table.php` | Tabel `tujuan_topup`: e-wallet dan Virtual Account (kolom `jenis`) | R8 |
| `database/migrations/2026_12_18_000003_create_transaksi_topup_table.php` | Tabel `transaksi_topup`: riwayat, status, status dana, penyebab, nomor referensi | R5, R7 |
| `database/seeders/DatabaseSeeder.php` | Data simulasi: saldo Rp1.265.000, saldo minimal Rp50.000, biaya admin Rp1.000; GoPay, OVO, DANA, ShopeePay, BCA Virtual Account | - |
| `app/Models/Rekening.php`, `TujuanTopup.php`, `TransaksiTopup.php` | Model Eloquent; `saldoBisaDigunakan()` = total saldo - saldo minimal - biaya admin | R1 |
| `app/Http/Controllers/TopupController.php` | Halaman utama, proses top-up, riwayat | R4, R5, R7 |
| `resources/views/topup.blade.php` | Tampilan (dari `src/index.html` v0.5.0) | semua |
| `routes/web.php` | Rute aplikasi | - |

## Rute
| Metode | Alamat | Fungsi |
| --- | --- | --- |
| GET | `/` | Purwarupa top-up (data dari database). Mendukung `?uji` dan `?uji&gagal` |
| POST | `/topup` | Memproses top-up setelah PIN. Nominal di atas saldo yang bisa digunakan dicatat gagal dengan dana tidak terpotong |
| GET | `/transaksi` | Riwayat transaksi (JSON); dipakai layar Mutasi |
| GET | `/uji` | Uji kebergunaan: tugas, kuesioner, dan metrik otomatis bersama purwarupa |
| POST | `/uji` | Menyimpan hasil satu sesi uji ke tabel `hasil_uji` |
| GET | `/uji/rekap` | Rekap hasil uji yang mudah dibaca (ringkasan + per responden); tambahkan `?key=` bila `UJI_KEY` diisi |
| GET | `/uji/hasil`, `/uji/hasil.csv` | Ekspor hasil uji (JSON/CSV); tambahkan `?key=` bila `UJI_KEY` diisi di `.env` |

## Menjalankan di Laragon
1. Salin folder proyek ke `C:\laragon\www\` lalu klik **Start All** di Laragon.
2. Buka Terminal Laragon di folder proyek, lalu jalankan `composer install` (lewati bila folder `vendor` sudah ada).
3. Salin `.env.example` menjadi `.env`, lalu jalankan `php artisan key:generate`.
4. Buat database `uxskill` (Laragon → Database / HeidiSQL). Pengaturan `.env`: `DB_CONNECTION=mysql`, `DB_DATABASE=uxskill`, `DB_USERNAME=root`, `DB_PASSWORD=` (kosong).
5. Jalankan `php artisan migrate --seed`.
6. Jalankan `php artisan serve` lalu buka `http://127.0.0.1:8000`.

Untuk mengembalikan data ke awal: `php artisan migrate:fresh --seed`.

## Catatan perilaku
- Total Saldo di database tidak berkurang setelah top-up (data simulasi, sama dengan purwarupa HTML); setiap transaksi tercatat di `transaksi_topup`.
- Layar Mutasi menampilkan transaksi dari database, terbaru di atas. Pada `?uji&gagal`, entri gagal pembuka hanya ditampilkan di browser dan tidak disimpan ke database.
- Kesenjangan yang tercatat di `UX-SPEC.md` bagian 9 (status "sedang dicek", chip 38 px, mode Virtual Account bertahan, kontras) belum diubah pada versi ini.
