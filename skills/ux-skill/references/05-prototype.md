# Tahap 5: Purwarupa

## Ketentuan
- Purwarupa menjalankan alur utama dari awal sampai akhir dengan data simulasi.
- Interaksi: tombol, navigasi, input, bottom-sheet, keypad PIN, simulasi kegagalan.
- Tombol di luar alur menampilkan pesan singkat, bukan layar baru.
- Aksesibilitas: target sentuh 44 px, status tidak hanya warna, mode terang dan gelap, `prefers-reduced-motion`.
- Setiap layar dan komponen dapat ditelusuri ke requirement (R-nomor).

## Bentuk purwarupa di repositori ini
| Versi | Isi | Aturan |
| --- | --- | --- |
| HTML (`src/index.html`) | Satu file HTML + CSS + JavaScript, tanpa dependensi, tanpa permintaan jaringan | Dipublikasikan ke GitHub Pages |
| Laravel (`Laravel/UXSkill/`) | View Blade dari `src/index.html`; data saldo dan tujuan dari MySQL; top-up diproses `POST /topup` dengan validasi ulang di server | Tampilan dan alur harus sama dengan versi HTML; hanya memanggil rute aplikasinya sendiri |

Perubahan tampilan atau alur dilakukan di kedua versi sekaligus.

## Dukungan uji kebergunaan
- `?uji` menyembunyikan petunjuk skenario; `?uji&gagal` membuka layar gagal.
- Halaman `/uji` (Laravel) menggabungkan tugas, kuesioner, dan pencatatan metrik otomatis; lihat `06-usability-test.md`.

## Cek
- Alur: Beranda → Pilih E-Wallet → Input Nominal → Konfirmasi → PIN → Berhasil dapat diselesaikan tanpa error di console.
- Jalur pencegahan (peringatan sebelum PIN) dan jalur pemulihan (layar gagal → coba lagi) berjalan.
- Keterbatasan (fitur yang belum dibuat, data simulasi) ditulis di README dan `UX-SPEC.md` bagian kesenjangan.
- Versi aplikasi baru dicatat di `CHANGELOG.md`.
