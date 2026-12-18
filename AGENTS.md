# AGENTS.md

Panduan untuk AI coding agent yang bekerja di repositori ini. Manusia: baca `README.md` (PRD).

## Ringkasan proyek
- Purwarupa fitur top-up e-wallet dari rekening bank di aplikasi mobile banking (tugas mata kuliah Rekayasa Interaksi / UX).
- Masalah yang diselesaikan: halaman input nominal tidak menampilkan saldo yang bisa digunakan, sehingga top-up bisa gagal setelah PIN dan pengguna cemas saldo terpotong.
- Persona: Farrel Abimanyu, mahasiswa 19-22 tahun. Requirement R1-R8 ada di `skills/ux-skill/references/project-context.md`.
- Tumpukan teknologi: (1) `src/index.html`: satu file HTML + CSS + JavaScript murni, tanpa framework dan tanpa backend (dipublikasikan ke GitHub Pages); (2) `Laravel/UXSkill/`: Laravel 13 (PHP 8.3) + MySQL dengan view Blade yang berasal dari `src/index.html`.
- Sumber kebenaran fitur dan requirement: PRD di `README.md`.

## Struktur repositori
| Path | Isi |
| --- | --- |
| `README.md` | PRD (fitur, requirement, status implementasi) |
| `CHANGELOG.md` | Riwayat versi aplikasi (purwarupa) |
| `AGENTS.md` | Panduan ini |
| `skills/ux-skill/` | UX Skill (8 tahap). Baca `SKILL.md` sebelum mengerjakan tugas UX; templat tiap tahap dan konteks proyek (R1-R8, status, ringkasan hasil uji) ada di `references/` |
| `UX-SPEC.md`, `INTERACTION-SPEC.md`, `DESIGN-SYSTEM.md`, `ACCEPTANCE-CRITERIA.md` | Spesifikasi turunan dari purwarupa; perbarui bila perilaku, tampilan, atau requirement berubah |
| `PERBANDINGAN-PRD-vs-UX-SKILL.md` | Perbandingan PRD only vs PRD + UX Skill |
| `src/index.html` | Purwarupa HTML (GitHub Pages) |
| `Laravel/UXSkill/` | Versi Laravel + MySQL: migration, seeder, model, `TopupController`, view `topup.blade.php`, serta halaman uji kebergunaan (`UjiController`, `app/Support/KuesionerUji.php`, `partials/panel-uji.blade.php`, `rekap-uji.blade.php`). Dump database di `database/uxskill.sql`. Panduan di `Laravel/UXSkill/README.md` |
| `docs/wireframe/` | Wireframe 8 layar (PNG) |
| `.github/workflows/deploy.yml` | Deployment otomatis folder `src/` ke GitHub Pages |

## Setup dan menjalankan
**Versi HTML** (tanpa dependensi):
- Buka `src/index.html` langsung di browser, atau
- Jalankan server lokal: `python3 -m http.server 8000 --directory src`, lalu buka `http://localhost:8000`.
- Alternatif: ekstensi Live Server di VS Code.

**Versi Laravel** (`Laravel/UXSkill/`, butuh PHP 8.3, Composer, MySQL; contoh lokal memakai Laragon):
1. `composer install`, lalu salin `.env.example` menjadi `.env` dan isi koneksi database.
2. `php artisan key:generate`, lalu `php artisan migrate --seed` (atau impor `database/uxskill.sql`).
3. `php artisan serve`, lalu buka `/` (purwarupa) atau `/uji` (uji kebergunaan).
4. Isi `UJI_KEY` di `.env` agar `/uji/rekap` dan `/uji/hasil.csv` hanya bisa dibuka dengan `?key=`.

## Perintah build dan test
- Build: tidak ada. Berkas di `src/` dipublikasikan apa adanya.
- Test otomatis: belum ada. Jangan menyatakan "semua test lulus"; gunakan pemeriksaan manual di bawah.

## Instruksi pengujian (manual)
Setelah mengubah `src/index.html`, jalankan dan pastikan tidak ada error di console browser:
1. Alur utama: Beranda -> Pilih E-Wallet -> Input Nominal -> Konfirmasi -> PIN -> Berhasil.
2. Peringatan sebelum PIN: ketik `1215000` di Input Nominal, lalu Lanjut. Peringatan tampil dan layar PIN tidak terbuka.
3. Jalur gagal: ketik `1215000`, Lanjut, pilih "Tetap lanjutkan (tidak disarankan)", lanjut sampai PIN. Layar Gagal tampil, lalu "Coba lagi dengan nominal maksimal" menuju Konfirmasi dan Berhasil.
   Nominal sampai Rp1.214.000 (misalnya lewat "Gunakan maksimal") harus langsung berhasil.
4. Jalur lain: Mutasi, Pusat Bantuan, dan jalur BCA Virtual Account terbuka dan tombol kembali bekerja.
5. Tampilan: periksa mode terang dan gelap, serta lebar layar ponsel.
6. Versi Laravel: ulangi langkah 1-4 di `/`; pastikan transaksi tersimpan dan tampil di Mutasi. Untuk perubahan halaman uji, jalankan satu sesi `/uji` sampai terkirim dan periksa barisnya di `/uji/rekap`.

## Gaya kode dan konvensi
- Satu file `src/index.html`; CSS dan JavaScript di dalam file yang sama.
- Tanpa library eksternal (CDN, font eksternal). `src/index.html` tanpa permintaan jaringan; view Laravel hanya memanggil rute aplikasinya sendiri (`POST /topup`, `GET /transaksi`).
- Perubahan tampilan atau alur dilakukan di `src/index.html` dan `Laravel/UXSkill/resources/views/topup.blade.php` agar keduanya tetap sama.
- Bahasa antarmuka: Indonesia, bahasa awam tanpa istilah teknis. Format uang `Rp1.214.000`.
- Status tidak boleh dibedakan hanya dengan warna; selalu sertakan ikon atau teks.
- Target sentuh minimal 44 px; dukung mode terang dan gelap; hormati `prefers-reduced-motion`.
- Tombol di luar alur utama cukup menampilkan pesan singkat, bukan layar baru.
- Perubahan kecil dan terfokus; jangan memformat ulang seluruh berkas.

## Aturan kerja
1. Baca `skills/ux-skill/SKILL.md` dan ikuti urutan kerjanya untuk setiap perubahan desain, requirement, atau purwarupa.
2. Setiap perubahan fitur harus bisa ditelusuri ke requirement (R1-R8). Jangan menambah fitur tanpa requirement.
3. Jangan mengklaim hasil uji, angka riset, atau data yang tidak ada di repositori. Target UX di PRD adalah usulan, bukan hasil pengukuran.
4. Semua angka pada purwarupa adalah data simulasi; jangan menyajikannya sebagai aturan bank yang sebenarnya.

## Dokumentasi yang harus ikut diperbarui
- `CHANGELOG.md` hanya mencatat perubahan aplikasi (purwarupa) per versi, dengan kelompok Added, Changed, Removed, Fixed. Perubahan dokumen (PRD, skill, AGENTS.md) tidak dicatat di sana.
- Bila perubahan aplikasi mengubah perilaku, tampilan, atau hasil pemeriksaan, perbarui juga `UX-SPEC.md`, `INTERACTION-SPEC.md`, `DESIGN-SYSTEM.md`, dan `ACCEPTANCE-CRITERIA.md`.
- Bila perubahan aplikasi memengaruhi fitur, perbarui "Status Implementasi" dan "Versi aplikasi" di `README.md`, serta nomor versi di `<title>`/judul `src/index.html`.

## Pertimbangan keamanan
- Jangan menambahkan secret, token, kunci API, atau data pribadi (termasuk data nasabah nyata) ke repositori. `.env` tidak pernah di-commit; hasil uji peserta (tabel `hasil_uji`, ekspor CSV, rekap) tidak disimpan di repositori.
- Jangan menambahkan skrip atau sumber daya dari pihak ketiga ke purwarupa.
- Workflow deployment hanya memakai izin minimal (`contents: read`, `pages: write`, `id-token: write`); jangan memperluas izin tanpa alasan.

## Commit dan pull request
- Format pesan commit: `<jenis>: <ringkasan singkat>`, dengan jenis `feat`, `fix`, `docs`, `style`, atau `chore`. Contoh: `feat: tambah layar Mutasi`.
- Satu commit untuk satu perubahan logis; perubahan aplikasi dan entri CHANGELOG-nya boleh dalam satu commit.
- Deployment berjalan otomatis saat push ke `main` (GitHub Pages, sumber "GitHub Actions"). Pastikan alur utama berjalan sebelum push.
- Deskripsi PR menyebut requirement (R-nomor) yang terdampak dan hasil pemeriksaan manual.

## Definisi selesai
Perubahan selesai bila: pemeriksaan manual lulus tanpa error di console, requirement terkait terpenuhi, `CHANGELOG.md` (khusus perubahan aplikasi) dan status di `README.md` diperbarui, serta tidak ada klaim tanpa bukti.
