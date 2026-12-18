# Tahap 6: Uji Kebergunaan

## 1. Rencana
- **Tujuan:** memeriksa apakah target UX requirement tercapai pada purwarupa, dan menemukan hambatan pemakaian.
- **Peserta:** minimal 5 orang dari kelompok sasaran (persona). Catat profil singkat: usia, status, frekuensi mobile banking, bank, pengalaman top-up dan top-up gagal.
- **Metode:** pilih salah satu dan tulis alasannya.
  - *Moderated* (tatap muka, Think Aloud): fasilitator mengamati dan mencatat ucapan peserta.
  - *Unmoderated remote*: peserta mengerjakan sendiri lewat tautan; perilaku dicatat otomatis, Think Aloud diganti jawaban tertulis.
- **Skenario dan tugas:** satu skenario realistis, lalu tugas netral (tidak menyebut tombol atau letak jawaban). Tiap tugas punya kriteria berhasil yang diturunkan dari UX requirement. Uji nominal di bawah, tepat pada, dan di atas saldo yang bisa digunakan.

## 2. Instrumen
| Instrumen | Isi |
| --- | --- |
| Profil | 5–7 pertanyaan singkat |
| Pertanyaan setelah tiap tugas | Pertanyaan pemahaman (jawaban yang bisa dinilai benar/salah), skala kemudahan atau kejelasan 1–5, komentar |
| System Usability Scale (SUS) | 10 butir skala 1–5. Skor = (Σ(butir ganjil − 1) + Σ(5 − butir genap)) × 2,5; acuan umum 68 |
| Masukan akhir | Bagian paling membingungkan, paling membantu, perlu diperbaiki |
| Metrik otomatis (bila ada) | Durasi, jumlah ketukan, urutan layar, pilihan di peringatan, sampai PIN atau tidak, hasil top-up, waktu dari gagal ke berhasil |

## 3. Pencatatan
| Peserta | Tugas | Berhasil? | Waktu (detik) | Ketukan | Error | Keyakinan dana (1–5) | Catatan |
| --- | --- | --- | --- | --- | --- | --- | --- |

Error = aksi keliru terhadap instruksi (misalnya tujuan salah, nominal salah, mengabaikan peringatan).

## 4. Analisa dan pelaporan
1. Periksa kualitas data dulu: tugas yang tidak dikerjakan, instruksi yang tidak diikuti, jawaban yang bertentangan dengan log, jenis perangkat.
2. Hitung ulang keberhasilan dari data mentah bila kriteria otomatis terlalu ketat atau longgar; tulis kriteria yang dipakai.
3. Bandingkan setiap hasil dengan target UX requirement: tercapai, hampir, atau belum tercapai. Sebutkan n bila kecil.
4. Kode jawaban terbuka (misalnya jelas, sebagian, belum tepat) dan kutip seperlunya, apa adanya.
5. Susun masalah usability dengan Frequency, Severity (1 kosmetik sampai 5 tidak bisa menyelesaikan tugas), Priority, dan rekomendasi yang menyebut R-nomor. Pisahkan temuan heuristik dari temuan data uji.
6. Turunkan perbaikan pada aplikasi, lalu catat di CHANGELOG sebagai versi baru (Changed/Fixed) setelah diterapkan. Perbarui kolom hasil di `ACCEPTANCE-CRITERIA.md` dan target di PRD.

## 5. Pelaksanaan di repositori ini
- Halaman `/uji` pada versi Laravel (https://uxskill.infinityfree.me/uji); hasil di tabel `hasil_uji`, rekap di `/uji/rekap`, ekspor di `/uji/hasil.csv` (dilindungi `UJI_KEY`).
- Uji 18 Desember 2026, 9 responden, tanpa moderator. Tugas: (1) top-up GoPay sebesar mungkin, (2) top-up OVO Rp1.215.000, (3) top-up OVO Rp1.215.000 apa adanya, pastikan status dana, lalu selesaikan.
- Dokumen hasil: Kuesioner (5.1), bukti penyebaran (5.2), Analisa Hasil Kuesioner beserta data mentah dan rekap (5.3), Analisa UX (5.4). Ringkasan ada di `project-context.md`.

## Cek
- Tidak ada angka, kutipan, atau jumlah peserta yang tidak benar-benar dikumpulkan.
- Hasil yang tidak mencapai target tetap dilaporkan.
- Angka sama di semua dokumen (analisa, Worksheet, PRD, ACCEPTANCE-CRITERIA).
