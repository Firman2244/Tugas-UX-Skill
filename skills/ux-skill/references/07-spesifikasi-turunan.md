# Tahap 7: Spesifikasi Turunan

Empat dokumen ini diturunkan dari purwarupa dan PRD yang sudah ada. Tulis "Catatan asal dokumen" di awal tiap dokumen: tanggal, versi aplikasi yang dibaca, dan cara pemeriksaan. Dokumen mendeskripsikan apa yang dibangun, bukan mendahului purwarupa.

## UX-SPEC.md
| Bagian | Isi |
| --- | --- |
| Ringkasan | Produk, persona, masalah, moment of truth, prinsip, batasan data |
| Keterlacakan | Req → kebutuhan → layar → komponen → perilaku |
| Inventaris layar | ID layar, tujuan, tombol utama, keadaan khusus |
| Arsitektur informasi | Sitemap dan menu utama |
| Alur pengguna | Diagram Mermaid; sebut jalur sukses, pencegahan, pemulihan |
| Keadaan layar | Kosong, memuat, error, nonaktif, sukses |
| Konten dan bahasa | Istilah tetap, format uang, nada pesan |
| Target UX | Target dari PRD, dengan hasil uji bila sudah ada |
| Kesenjangan | Temuan pemeriksaan dan uji yang belum diperbaiki, dengan R-nomor |

## INTERACTION-SPEC.md
Data dan aturan (rumus batas), state aplikasi, tabel Pemicu → Respons per layar, parameter URL, waktu dan gerak, aksesibilitas interaksi, hal di luar cakupan, dan perbedaan antarversi (HTML vs Laravel, halaman uji).

## DESIGN-SYSTEM.md
Prinsip, token warna terang/gelap beserta rasio kontras yang dihitung, tipografi, jarak dan radius, komponen (tombol, chip, kartu, bottom-sheet, banner status, keypad), ikon, aksesibilitas, dan hal yang belum ada.

## ACCEPTANCE-CRITERIA.md
Kriteria per requirement dalam bentuk Given / When / Then, dengan kolom **Cara periksa** dan **Hasil**.

| ID | Kriteria | Cara periksa | Hasil |
| --- | --- | --- | --- |
| AC-R?.? | **Given** ..., **when** ..., **then** ... | Langkah yang bisa diulang | Lulus / Tidak lulus / Belum diuji |

- Sertakan nilai batas (misalnya tepat pada batas dan satu rupiah di atasnya).
- Kriteria yang butuh peserta diisi dari uji kebergunaan (tahap 6) dan menyebut n.
- Tutup dengan ringkasan jumlah lulus, tidak lulus, belum diuji; yang tidak lulus dicatat di kesenjangan UX-SPEC.

## Cek
- Keempat dokumen menyebut versi aplikasi yang sama dan saling menautkan.
- Setiap kriteria dan komponen menyebut R-nomor.
- Perbarui keempatnya bila perilaku, tampilan, requirement, atau hasil uji berubah.
