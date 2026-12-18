# Change Log

Catatan perubahan versi aplikasi (purwarupa) Top-up E-Wallet Mobile Banking.
Format: [versi] - tanggal, lalu daftar Added / Changed / Removed / Fixed. Versi terbaru ada di bagian atas.

## [0.7.0] - 2026-12-18
### Added
- Halaman uji kebergunaan tanpa moderator di versi Laravel (`/uji`): pembuka, profil peserta, 3 tugas dengan instruksi netral, pertanyaan setelah tiap tugas, System Usability Scale (10 butir), dan masukan akhir dalam satu halaman bersama purwarupa.
- Metrik otomatis per tugas: durasi, jumlah ketukan, urutan layar, munculnya peringatan dan pilihan peserta, sampai/tidaknya layar PIN, hasil top-up, penggunaan "Gunakan maksimal" dan "Coba lagi", serta waktu dari layar gagal ke berhasil.
- Tabel `hasil_uji` dan kolom `transaksi_topup.kode_sesi`; skor SUS dihitung server.
- Ekspor hasil: `GET /uji/hasil` (JSON) dan `GET /uji/hasil.csv` (CSV), dapat dilindungi dengan `UJI_KEY` di `.env`.
- Halaman rekap `GET /uji/rekap`: ringkasan per pertanyaan (jumlah pilihan, rata-rata skala, daftar jawaban isian), metrik per tugas, tabel SUS, dan jawaban per responden; dapat dicetak atau disimpan sebagai PDF.
### Changed
- Layar Mutasi pada sesi uji hanya menampilkan transaksi sesi itu; tanpa sesi, transaksi dari sesi uji tidak ditampilkan.

## [0.6.0] - 2026-12-18
### Added
- Versi Laravel 13 dengan database MySQL di folder `Laravel/UXSkill/`: tabel `rekening`, `tujuan_topup` (e-wallet dan BCA Virtual Account), dan `transaksi_topup`, beserta seeder data simulasi.
- Top-up diproses di server (`POST /topup`): nominal divalidasi ulang terhadap saldo yang bisa digunakan; transaksi berhasil dan gagal disimpan dengan status dana dan nomor referensi.
- Riwayat transaksi dalam JSON (`GET /transaksi`).
### Changed
- Layar Mutasi pada versi Laravel membaca riwayat dari database, bukan dari memori browser.
- Saldo, saldo minimal, biaya admin, daftar e-wallet, dan nama Virtual Account diambil dari database; nomor referensi dibuat server.
### Catatan
- Tampilan dan alur sama dengan `src/index.html` v0.5.0, yang tetap dipakai untuk GitHub Pages.

## [0.5.0] - 2026-12-13
### Added
- Pilihan "Tetap lanjutkan (tidak disarankan)" pada peringatan nominal melebihi batas, sehingga pengguna yang mengabaikan peringatan bisa menjalani alur gagal dan pemulihan.
- Alamat dengan `gagal` (misalnya `?uji&gagal`) membuka purwarupa langsung di layar top-up gagal, untuk kebutuhan pengujian kebergunaan.
### Changed
- Top-up kini gagal hanya bila nominal melebihi saldo yang bisa digunakan dan pengguna memilih "Tetap lanjutkan". Penyebab di layar gagal menjadi nominal melebihi saldo yang bisa digunakan; tombol menjadi "Coba lagi dengan nominal maksimal (Rp1.214.000)" yang mengisi nominal maksimal.
- Layar Konfirmasi menampilkan "Saldo tidak mencukupi" untuk nominal di atas batas.
### Fixed
- Top-up dengan nominal sampai batas maksimal tidak lagi gagal pada percobaan pertama (aturan sementara pada v0.4.1 dan v0.4.2).
### Removed
- Kotak simulasi kegagalan (checkbox) beserta aturan gagal satu kali.

## [0.4.2] - 2026-12-13
### Fixed
- Top-up pertama tidak lagi selalu gagal. Sejak v0.4.1 kegagalan simulasi berlaku untuk nominal berapa pun sehingga percobaan pertama di setiap pemuatan halaman selalu gagal.
### Changed
- Kegagalan simulasi kini hanya terjadi satu kali saat nominal sama dengan nominal maksimal (misalnya lewat "Gunakan maksimal"); nominal lain langsung berhasil. Teks pada kotak simulasi disesuaikan.

## [0.4.1] - 2026-12-13
### Fixed
- Kolom nominal di Input Nominal tidak lagi menampilkan angka lama setelah pengguna kembali dari Konfirmasi atau memakai "Coba lagi"; kolom, hint validasi, dan nominal di Konfirmasi kini selalu sama.
- Simulasi top-up gagal tidak lagi mengubah Total Saldo dan "Saldo yang bisa digunakan". Sebelumnya saldo turun Rp64.000 (menjadi Rp1.201.000 dan Rp1.150.000) padahal layar gagal menyatakan dana tidak terpotong.
### Changed
- Penyebab pada layar gagal menjadi "Layanan e-wallet sedang tidak merespons"; kegagalan simulasi berlaku satu kali untuk nominal berapa pun (sebelumnya hanya nominal di atas Rp1.150.000).
- Tombol di layar gagal menjadi "Coba lagi dengan nominal [nominal yang diisi]" dan mempertahankan tujuan serta nominal; teks "Langkah berikutnya" disesuaikan.

## [0.4.0] - 2026-12-12
### Added
- Mode uji: membuka `index.html?uji` menyembunyikan kotak simulasi kegagalan dan petunjuk alur, agar peserta uji kebergunaan tidak melihat skenario di balik purwarupa. Tanpa `?uji`, tampilan tetap seperti sebelumnya.
### Changed
- Nomor versi pada judul halaman menjadi v0.4.0.
### Catatan
- Tidak ada perubahan fitur atau alur bagi pengguna.

## [0.3.0] - 2026-11-29
### Changed
- Tampilan ponsel diperbarui: bingkai perangkat dengan status bar (jam berjalan), kartu saldo gradien di Beranda, ikon pada menu layanan, dan bottom navigation dengan penanda halaman aktif.
- Alur top-up diberi indikator langkah (1 sampai 4) di Pilih E-Wallet, Input Nominal, Konfirmasi, dan PIN.
- Kolom nominal dibuat besar dengan awalan "Rp"; hint validasi dibacakan pembaca layar (aria-live).
- Status pada layar gagal, berhasil, dan peringatan memakai ikon lingkaran bersama teks; layar berhasil menampilkan tanda centang besar.
- Baris ringkasan, keypad PIN, tombol (bentuk dan efek tekan), serta tombol kembali (44 px, bulat) dirapikan; fokus keyboard kini terlihat jelas.
- Transisi antarlayar, bottom-sheet peringatan, toast, dan animasi PIN ditambahkan; semua animasi dimatikan bila pengguna memilih prefers-reduced-motion.
### Catatan
- Tidak ada perubahan fitur atau alur; hanya tampilan dan kenyamanan penggunaan.

## [0.2.0] - 2026-11-29
### Added
- Layar Mutasi: riwayat top-up selama sesi dengan status Berhasil atau "Gagal, dana tidak terpotong"; tampil empty state bila belum ada transaksi.
- Layar Pusat Bantuan: aturan saldo minimum dan biaya admin, serta tombol Hubungi Layanan Pelanggan (pesan simulasi).
- Jalur top-up via BCA Virtual Account di Pilih E-Wallet; memakai halaman Input Nominal yang sama dengan jalur e-wallet.
### Changed
- Tombol Mutasi dan Bantuan di Beranda kini membuka layar Mutasi dan Pusat Bantuan.
- "Cek Mutasi" dan "Hubungi CS" di layar gagal kini membuka layar Mutasi dan Pusat Bantuan.
- "Baca aturan lengkap" di Input Nominal kini membuka Pusat Bantuan; tombol kembali mengembalikan pengguna ke layar asal.
- Judul halaman purwarupa menampilkan nomor versi.
### Removed
- Pesan simulasi "di luar alur prototipe" pada tombol Mutasi, Bantuan, Cek Mutasi, Hubungi CS, dan "Baca aturan lengkap" (diganti layar sungguhan).

## [0.1.0] - 2026-11-23
### Added
- Purwarupa interaktif `src/index.html` (satu file HTML, tanpa dependensi, data simulasi) dengan 8 layar: Beranda, Pilih E-Wallet, Input Nominal, Peringatan Nominal, Konfirmasi, PIN, Top-up Gagal, Top-up Berhasil.
- Input Nominal menampilkan Total Saldo, "Saldo yang bisa digunakan", dan teks bantu (saldo minimal, biaya admin).
- Validasi nominal dan peringatan sebelum PIN dengan pilihan "Gunakan nominal maksimal" atau "Ubah nominal".
- Tombol "Gunakan maksimal" dan nominal rekomendasi.
- Layar top-up gagal: status dana, penyebab, nominal maksimal, tombol "Coba lagi dengan nominal maksimal", Cek Mutasi, dan Hubungi CS.
- Simulasi top-up gagal setelah PIN (kotak centang).
### Catatan
- Cek Mutasi, Hubungi CS, tombol Mutasi dan Bantuan, serta "Baca aturan lengkap" hanya menampilkan pesan simulasi.
- Belum ada: jalur BCA Virtual Account, layar Mutasi, dan Pusat Bantuan.
