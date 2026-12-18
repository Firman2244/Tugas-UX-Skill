# DESIGN-SYSTEM

Sistem desain purwarupa **Top-up E-Wallet Mobile Banking** (versi aplikasi 0.5.0). Nilai di bawah diambil dari variabel CSS dan aturan gaya di `src/index.html`.
Dokumen pendamping: [UX-SPEC.md](UX-SPEC.md), [INTERACTION-SPEC.md](INTERACTION-SPEC.md), [ACCEPTANCE-CRITERIA.md](ACCEPTANCE-CRITERIA.md).

> **Catatan asal dokumen.** Disusun pada 18 Desember 2026 dengan membaca kode v0.5.0. Rasio kontras pada bagian 2 dihitung dengan rumus WCAG 2.x dari nilai heksadesimal; hasilnya bukan hasil uji aksesibilitas dengan pengguna atau alat bantu.

## 1. Prinsip
1. Satu tujuan dan satu tombol utama per layar.
2. Status tidak hanya dengan warna: selalu ada ikon dan teks.
3. Target sentuh minimal 44 px.
4. Mendukung mode terang dan gelap; menghormati `prefers-reduced-motion`.
5. Tanpa font, ikon, atau skrip dari luar (tidak ada permintaan jaringan).

## 2. Warna
Token didefinisikan di `:root`. Mode gelap mengikuti `prefers-color-scheme: dark`. Atribut `data-theme` didukung oleh CSS tetapi belum ada kontrol di antarmuka untuk mengubahnya.

| Token | Peran | Terang | Gelap |
| --- | --- | --- | --- |
| `--bg` | Latar halaman | `#eef1f5` | `#10141b` |
| `--card` | Permukaan layar dan kartu | `#ffffff` | `#1b222d` |
| `--ink` | Teks utama | `#1c2430` | `#eef1f6` |
| `--mut` | Teks sekunder, label | `#667085` | `#9aa4b5` |
| `--line` | Garis dan batas | `#d0d5dd` | `#364152` |
| `--pri` | Aksi utama, tautan, fokus | `#1d5fd1` | `#6ea0f5` |
| `--onpri` | Teks di atas `--pri` | `#ffffff` | `#0b1220` |
| `--soft` | Latar lembut (kotak saldo, chip aktif, keypad) | `#e8f0fd` | `#1f2c47` |
| `--warn` / `--warnb` | Latar / aksen peringatan | `#fff4e0` / `#d98a00` | `#3a2d12` / `#f0b03a` |
| `--ok` / `--okb` | Latar / aksen berhasil | `#e6f6ec` / `#1b8a4b` | `#12301f` / `#58c985` |
| `--bad` / `--badb` | Latar / aksen error | `#fdeaea` / `#c0392b` | `#3a1818` / `#f08a7e` |

Warna tambahan: kartu saldo (hero) gradien `#1747a6` → `#2f6fe0` (135°) dengan teks putih; bingkai ponsel `#1b2230`; toast `#222` dengan teks putih. Token `--pri2` didefinisikan tetapi tidak dipakai.

### Kontras (dihitung)
| Pasangan | Terang | Gelap | Catatan |
| --- | --- | --- | --- |
| Teks utama pada kartu | 15,62 | 14,12 | Lulus |
| Teks sekunder pada kartu | 4,97 | 6,36 | Lulus (≥ 4,5) |
| Teks sekunder pada kotak `.soft` | **4,34** | 5,53 | Terang di bawah 4,5 untuk teks 13 px |
| Teks tombol utama | 5,82 | 7,14 | Lulus |
| Tautan "Baca aturan lengkap" pada kartu | 5,82 | 6,10 | Lulus |
| Tab navigasi aktif pada `.soft` | 5,07 | 5,31 | Lulus |
| Teks error pada kartu | 5,44 | 6,58 | Lulus |
| Teks utama pada banner berhasil / peringatan | 13,95 / 14,33 | 12,63 / 11,86 | Lulus; status dibaca dari teks |
| Ikon berhasil pada latar `--ok` | 3,92 | 6,88 | Elemen non-teks (batas 3,0): lulus |
| Ikon peringatan pada latar `--warn` | **2,54** | 7,02 | Di bawah 3,0 pada mode terang; ikon didampingi teks sehingga status tidak bergantung pada warna |
| Teks putih pada hero, ujung gelap `#1747a6` | 8,44 | - | Lulus |
| Teks putih pada hero, ujung terang `#2f6fe0` | **4,70** | - | Lulus untuk teks penuh; label 82% putih turun ke **3,70** dan keterangan kecil 78% putih ke **3,49** di ujung terang |
| Teks putih pada toast | 15,91 | - | Lulus |

Temuan perbaikan yang layak dipertimbangkan: perkuat `--mut` pada `.soft` di mode terang, gelapkan `--warnb` atau beri batas pada ikon peringatan, dan naikkan opasitas teks kecil pada hero.

## 3. Tipografi
Keluarga huruf: `system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif` (tanpa font eksternal). Angka uang memakai `font-variant-numeric: tabular-nums`.

| Peran | Ukuran | Berat |
| --- | --- | --- |
| Teks dasar | 15 px / 1,4 | 400 |
| Judul halaman (h1 di atas bingkai) | 15 px | 700 |
| Judul layar (`.top b`) | 18 px | 700 |
| Saldo hero (`.hero .big`) | 28 px | 700 |
| Angka besar (`.big`) | 20 px | 700 |
| Kolom nominal | 26 px | 700 |
| Label, teks bantu | 13 px | 400 |
| Hint, catatan | 12,5 px | 400 |
| Label bottom nav, menu | 11,5 px | 400-700 |
| Keterangan kaki (`.tag`) | 11 px | 400 |

## 4. Jarak, bentuk, bayangan
| Hal | Nilai |
| --- | --- |
| Padding layar | 10 px atas, 18 px kiri-kanan, 18 px bawah |
| Lebar maksimum konten | 420 px |
| Radius bingkai ponsel / hero / kartu / tombol / bottom-sheet (atas) / chip | 34 / 20 / 16 / 14 / 18 / 20 px |
| Bingkai ponsel | Cincin 9 px `#1b2230` + garis 2 px, bayangan lembut |
| Tombol utama | Bayangan biru lembut; efek tekan `scale(.97)` |
| Fokus | Outline 3 px `--pri`, offset 2 px |

## 5. Komponen
| Komponen | Kelas / id | Keadaan |
| --- | --- | --- |
| Bilah atas | `.top` | Tombol kembali + judul |
| Tombol kembali | `button.back` | 44 x 44 px, bulat; fokus |
| Tombol utama | `button.p` | Biasa, tekan, nonaktif (opasitas 45%), fokus |
| Tombol sekunder | `button` | Garis tipis, latar kartu |
| Tombol bergaris putus | `#wgo` | Aksi berisiko ("Tetap lanjutkan") |
| Chip | `.chips button`, `.on` | Biasa, terpilih (latar `--soft`, garis `--pri`); tinggi 38 px |
| Kartu | `.box`, `.box.soft` | Informasi dikelompokkan; `.soft` untuk penekanan |
| Kartu saldo | `.hero` | Gradien biru, teks putih |
| Baris ringkasan | `.row` | Label (abu) kiri, nilai tebal kanan |
| Kolom nominal | `.amtw` + `#amt` | Awalan "Rp"; garis berubah ke `--pri` saat fokus |
| Hint validasi | `#hint`, `.err` | Netral, valid, error (merah, tebal); `aria-live` |
| Banner status | `.st.ok`, `.st.w` | Ikon bulat + teks; berhasil (hijau) dan peringatan (kuning) |
| Tanda centang besar | `.okmark` | Layar Berhasil; animasi muncul |
| Bottom-sheet + dim | `#warn`, `#dim` | Tampil/sembunyi; `role="alertdialog"` |
| Titik PIN | `.dots i` | Kosong / terisi (`.f`) |
| Keypad | `.pad button` | 3 kolom; tinggi minimal 52 px |
| Indikator langkah | `.prog` | Bar + teks "Langkah n dari 4" |
| Menu layanan | `.menu button` | Ikon 46 px + label |
| Bottom navigation | `.nav button`, `.on` | Biasa, aktif (`aria-current="page"`) |
| Toast | `#toast` | Muncul 2,2 detik |
| Spinner | `.spin` | Berputar 1 detik; diam bila reduced-motion |

## 6. Gerak
| Animasi | Durasi | Dimatikan oleh `prefers-reduced-motion` |
| --- | --- | --- |
| Transisi layar (`in`) | 0,22 detik | Ya |
| Bottom-sheet dan toast (`up`) | 0,25 / 0,2 detik | Ya |
| Tanda centang (`pop`) | 0,45 detik | Ya |
| Spinner (`r`) | 1 detik, berulang | Ya |

## 7. Aksesibilitas
- Target sentuh: tombol kembali 44 px; tombol utama 48 px; keypad ≥ 52 px; bottom nav 52 px. **Pengecualian:** chip nominal 38 px.
- Status berbasis ikon + teks; ikon dekoratif `aria-hidden="true"`.
- Landmark dinamis: `role="status"` (banner), `role="alertdialog"` (peringatan), `aria-live="polite"` (hint).
- Mode terang/gelap otomatis; animasi dimatikan sesuai preferensi sistem.
- Belum ada: kontrol tema manual, pengujian dengan pembaca layar, dan audit kontras otomatis.

## 8. Aturan penggunaan
- Satu tombol `.p` per layar; aksi lain memakai tombol sekunder.
- Aksi berisiko memakai garis putus dan label berimbuhan "(tidak disarankan)".
- Tambahkan warna baru hanya sebagai token di `:root` dan sediakan pasangan mode gelap.
- Jangan menambah font, ikon, atau skrip pihak ketiga.
