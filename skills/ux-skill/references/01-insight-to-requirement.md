# Tahap 1: Insight → Need → Requirement

## Langkah
1. Kumpulkan temuan riset dengan sumber (U-nomor, Likert, tangkapan layar).
2. Rumuskan user need dari tiap insight (kalimat kebutuhan, bukan solusi).
3. Turunkan Functional Requirement (apa yang dilakukan sistem) dan UX Requirement (kriteria pengalaman yang terukur).
4. Beri prioritas (Tinggi/Sedang/Rendah) dengan tiga kriteria: kedekatan dengan moment of truth, jumlah responden pendukung, mencegah vs memulihkan.
5. Tulis minimal 5 user story.
6. Cocokkan asumsi awal dengan temuan: Terdukung / Sebagian terdukung / Tidak sepenuhnya terdukung.

## Templat tabel
| ID | Research Insight (sumber) | User Need | Functional Requirement | UX Requirement (target usulan) | Prioritas |
| --- | --- | --- | --- | --- | --- |
| R? | ... (U?, Likert) | ... | ... | ... | ... |

## Templat user story
As a [pengguna], I want to [aksi], so that [manfaat].
Contoh: As a mahasiswa pengguna mobile banking, I want to melihat saldo yang bisa digunakan di halaman input nominal, so that saya tidak perlu menghitung atau menebak nominal maksimal.

## Cek
- Setiap requirement punya sumber insight. Target yang belum diuji ditandai "usulan".

## Hasil di repositori ini
- Tabel R1–R8 dan prioritas: `project-context.md`; fitur turunan R1–R8 di README bagian 3.
- Target UX requirement dipakai sebagai kriteria uji di tahap 6; setelah diuji, statusnya dicatat (tercapai atau belum), bukan dihapus.
