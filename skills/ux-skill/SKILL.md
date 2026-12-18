---
name: ux-skill
description: Panduan alur kerja UX end-to-end untuk proyek purwarupa aplikasi (riset insight, requirement dan user story, information architecture, user flow, wireframe, purwarupa, uji kebergunaan, spesifikasi turunan, dokumentasi). Gunakan saat diminta merancang, mengevaluasi, menguji, atau mendokumentasikan fitur UX, membuat worksheet, wireframe, purwarupa, UX-SPEC, INTERACTION-SPEC, DESIGN-SYSTEM, atau ACCEPTANCE-CRITERIA, terutama untuk proyek top-up e-wallet mobile banking di repositori ini.
---

# UX Skill

Skill ini memandu agent mengerjakan pekerjaan UX secara berurutan dan dapat ditelusuri: setiap keputusan desain harus terhubung ke temuan riset, setiap layar ke requirement, dan setiap klaim ke bukti.

## Prinsip
1. **Traceability.** Insight → Need → Requirement → Layar → Uji. Tanpa tautan ini, jangan menambah fitur.
2. **Jujur pada bukti.** Bedakan temuan riset, asumsi, dan usulan. Target yang belum diukur ditulis "usulan". Jangan mengarang kutipan, jumlah responden, atau hasil uji. Hasil yang gagal tetap dilaporkan.
3. **Bahasa awam.** Label dan pesan memakai kata yang dipahami pengguna sasaran, bukan istilah teknis.
4. **Cegah dulu, pulihkan kemudian.** Utamakan mencegah kegagalan (informasi dan validasi sebelum aksi), baru kemudian memulihkan (pesan error yang jelas, coba lagi).
5. **Sederhana.** Satu tujuan per layar, satu tombol utama per layar, tanpa layar yang tidak dibutuhkan alur.

## Alur kerja
Kerjakan tahap berikut berurutan; lewati tahap hanya bila hasilnya sudah ada di repositori. Setiap tahap punya templat dan cek di `references/`.

| Tahap | Keluaran | Templat | Hasil di repositori ini |
| --- | --- | --- | --- |
| 1. Insight → Need → Requirement | Tabel pemetaan, requirement (Functional dan UX), prioritas, user stories | `references/01-insight-to-requirement.md` | `references/project-context.md`, README bagian 3 |
| 2. Information Architecture | Content inventory, sitemap, card sorting, hubungan antarhalaman | `references/02-information-architecture.md` | `UX-SPEC.md` bagian 4 |
| 3. User Flow | Diagram alur utama, cabang error, dan pemulihan | `references/03-user-flow.md` | README bagian 4, `UX-SPEC.md` bagian 5 |
| 4. Wireframe | Wireframe 5–8 layar dan checklist | `references/04-wireframe.md` | `docs/wireframe/` |
| 5. Purwarupa | Purwarupa interaktif yang menjalankan alur utama | `references/05-prototype.md` | `src/index.html`, `Laravel/UXSkill/` |
| 6. Uji kebergunaan | Rencana uji, kuesioner, data hasil, analisa, perbaikan | `references/06-usability-test.md` | `/uji` di versi Laravel; hasil di folder Pengujian UX |
| 7. Spesifikasi turunan | `UX-SPEC.md`, `INTERACTION-SPEC.md`, `DESIGN-SYSTEM.md`, `ACCEPTANCE-CRITERIA.md` | `references/07-spesifikasi-turunan.md` | Berkas di akar repositori |
| 8. Dokumentasi dan perbandingan | PRD (`README.md`), `CHANGELOG.md`, `AGENTS.md`, perbandingan PRD only vs PRD + UX Skill | `references/08-dokumentasi.md` | Berkas di akar repositori |

Konteks proyek ini (persona, masalah, R1–R8, status versi, ringkasan hasil uji) ada di `references/project-context.md`. Baca file itu sebelum tahap mana pun.

## Aturan per tahap (ringkas)
- **Tahap 1.** Tiap requirement punya: insight dengan sumber (U1–U8 atau data Likert), user need, functional requirement, UX requirement terukur, prioritas. Prioritas memakai tiga kriteria: kedekatan dengan moment of truth, banyaknya responden pendukung, dan apakah mencegah atau hanya memulihkan.
- **Tahap 2.** Kedalaman navigasi maksimal 4 tingkat; menu utama dibatasi 3; label bahasa awam; tandai komponen [Ada] atau [Baru].
- **Tahap 3.** Alur harus memuat jalur sukses, jalur error (pencegahan), dan jalur pemulihan.
- **Tahap 4.** Cek tujuh elemen: Navigation, Hierarchy, CTA, Content, Feedback, Error state, Empty state. Tiap elemen harus bisa ditunjuk pada layar tertentu.
- **Tahap 5.** Lihat konvensi di `AGENTS.md`. Alur utama harus bisa dijalankan dari awal sampai akhir tanpa error. Bila ada lebih dari satu versi (HTML dan Laravel), tampilan dan alurnya harus sama.
- **Tahap 6.** Gunakan target dari UX requirement sebagai kriteria. Tugas ditulis netral (tidak menyebut tombol atau letak jawaban). Catat metrik perilaku dan jawaban peserta; hitung ulang keberhasilan dari data mentah bila kriteria otomatis tidak tepat; laporkan apa adanya, termasuk yang gagal dan keterbatasan data.
- **Tahap 7.** Spesifikasi diturunkan dari purwarupa dan PRD yang ada, ditulis dengan catatan asal dokumen. Kolom hasil di `ACCEPTANCE-CRITERIA.md` hanya diisi dari pemeriksaan atau uji yang benar-benar dijalankan.
- **Tahap 8.** PRD dan semua dokumen turunan sinkron dengan versi aplikasi dan hasil uji terbaru.

## Pemeriksaan sebelum menyerahkan hasil
- [ ] Setiap layar atau fitur terhubung ke requirement (R-nomor).
- [ ] Tidak ada klaim hasil uji atau data yang tidak punya sumber; jumlah peserta dan angka sama di semua dokumen.
- [ ] Alur utama diperiksa dari awal sampai akhir.
- [ ] Ada status untuk keadaan error dan kosong.
- [ ] Target UX yang sudah diuji ditandai tercapai atau belum; yang belum diuji tetap "usulan".
- [ ] PRD, spesifikasi turunan, dan `AGENTS.md` sudah diperbarui; bila aplikasi berubah, CHANGELOG mencatat versi baru.
