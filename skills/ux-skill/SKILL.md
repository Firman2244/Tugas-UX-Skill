---
name: ux-skill
description: Panduan alur kerja UX end-to-end untuk proyek purwarupa aplikasi (riset insight, requirement dan user story, information architecture, user flow, wireframe, purwarupa, uji kebergunaan). Gunakan saat diminta merancang, mengevaluasi, atau mendokumentasikan fitur UX, membuat worksheet, wireframe, atau purwarupa, terutama untuk proyek top-up e-wallet mobile banking di repositori ini.
---

# UX Skill

Skill ini memandu agent mengerjakan pekerjaan UX secara berurutan dan dapat ditelusuri: setiap keputusan desain harus terhubung ke temuan riset, setiap layar ke requirement, dan setiap klaim ke bukti.

## Prinsip
1. **Traceability.** Insight → Need → Requirement → Layar → Uji. Tanpa tautan ini, jangan menambah fitur.
2. **Jujur pada bukti.** Bedakan temuan riset, asumsi, dan usulan. Target yang belum diukur ditulis "usulan". Jangan mengarang kutipan, jumlah responden, atau hasil uji.
3. **Bahasa awam.** Label dan pesan memakai kata yang dipahami pengguna sasaran, bukan istilah teknis.
4. **Cegah dulu, pulihkan kemudian.** Utamakan mencegah kegagalan (informasi dan validasi sebelum aksi), baru kemudian memulihkan (pesan error yang jelas, coba lagi).
5. **Sederhana.** Satu tujuan per layar, satu tombol utama per layar, tanpa layar yang tidak dibutuhkan alur.

## Alur kerja
Kerjakan tahap berikut berurutan; lewati tahap hanya bila hasilnya sudah ada di repositori. Setiap tahap punya templat di `references/`.

| Tahap | Keluaran | Templat |
| --- | --- | --- |
| 1. Insight → Need → Requirement | Tabel pemetaan, requirement (Functional dan UX), prioritas, user stories | `references/01-insight-to-requirement.md` |
| 2. Information Architecture | Content inventory, sitemap, card sorting, hubungan antarhalaman | `references/02-information-architecture.md` |
| 3. User Flow | Diagram alur utama dan cabang error | `references/03-user-flow.md` |
| 4. Wireframe | Wireframe 5–8 layar dan checklist | `references/04-wireframe.md` |
| 5. Purwarupa | Purwarupa interaktif yang menjalankan alur utama | `references/05-prototype.md` |
| 6. Uji kebergunaan | Rencana uji, catatan hasil, perbaikan | `references/06-usability-test.md` |
| 7. Dokumentasi | PRD (README.md) sinkron dengan hasil; CHANGELOG.md untuk versi aplikasi | lihat bagian Dokumentasi |

Konteks proyek ini (persona, masalah, R1–R8) ada di `references/project-context.md`. Baca file itu sebelum tahap 1.

## Aturan per tahap (ringkas)
- **Tahap 1.** Tiap requirement punya: insight dengan sumber (U1–U8 atau data Likert), user need, functional requirement, UX requirement terukur, prioritas. Prioritas memakai tiga kriteria: kedekatan dengan moment of truth, banyaknya responden pendukung, dan apakah mencegah atau hanya memulihkan.
- **Tahap 2.** Kedalaman navigasi maksimal 4 tingkat; menu utama dibatasi 3; label bahasa awam; tandai komponen [Ada] atau [Baru].
- **Tahap 3.** Alur harus memuat jalur sukses, jalur error, dan jalur pemulihan.
- **Tahap 4.** Cek tujuh elemen: Navigation, Hierarchy, CTA, Content, Feedback, Error state, Empty state. Tiap elemen harus bisa ditunjuk pada layar tertentu.
- **Tahap 5.** Lihat konvensi di `AGENTS.md`. Alur utama harus bisa dijalankan dari awal sampai akhir tanpa error.
- **Tahap 6.** Gunakan target dari UX requirement. Laporkan hasil apa adanya, termasuk yang gagal.

## Dokumentasi
- Setiap fitur di PRD punya: Deskripsi, Fungsionalitas, Kegunaan yang diharapkan, Persyaratan non-fungsional.
- `CHANGELOG.md` hanya mencatat perubahan versi aplikasi (Added / Changed / Removed / Fixed), bukan perubahan dokumen. Status implementasi di PRD diperbarui bersamaan.

## Pemeriksaan sebelum menyerahkan hasil
- [ ] Setiap layar atau fitur terhubung ke requirement (R-nomor).
- [ ] Tidak ada klaim hasil uji atau data yang tidak punya sumber.
- [ ] Alur utama diperiksa dari awal sampai akhir.
- [ ] Ada status untuk keadaan error dan kosong.
- [ ] PRD sudah diperbarui; bila aplikasi berubah, CHANGELOG mencatat versi baru.
