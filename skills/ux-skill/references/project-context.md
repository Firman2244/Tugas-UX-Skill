# Konteks Proyek

**Produk:** fitur top-up e-wallet dari rekening bank di aplikasi mobile banking (bank secara umum; data riset dari pengguna BCA, BNI, dan bank digital BCA).
**Persona:** Farrel Abimanyu, mahasiswa 19–22 tahun.
**Masalah utama:** halaman input nominal tidak selalu menampilkan saldo yang bisa digunakan, saldo minimal, dan biaya admin, sehingga nominal dihitung atau ditebak dan top-up bisa gagal. Saat gagal, pengguna cemas saldo terpotong dan harus memastikan lewat mutasi atau layanan pelanggan.
**Batasan data:** riset dari 8 mahasiswa (U1–U8) dan rekap Likert 5 responden; belum dapat digeneralisasi. Target UX adalah usulan.

## Requirement (Worksheet 8)
| ID | Kebutuhan pengguna | Functional requirement | Prioritas |
| --- | --- | --- | --- |
| R1 | Tahu nominal maksimal saat mengetik | Tampilkan "Saldo yang bisa digunakan" di halaman input | Tinggi |
| R2 | Paham arti saldo, saldo minimal, biaya admin | Teks bantu bahasa awam | Tinggi |
| R3 | Isi nominal cepat tanpa takut melebihi batas | Tombol "Gunakan maksimal" dan nominal rekomendasi | Sedang |
| R4 | Diperingatkan sebelum PIN | Validasi nominal sebelum layar PIN, dengan saran nominal maksimal | Tinggi |
| R5 | Kepastian status uang dan penyebab saat gagal | Layar gagal: status dana, penyebab, nominal maksimal | Tinggi |
| R6 | Coba lagi tanpa menebak dan tanpa mengetik ulang | Tombol "Coba lagi dengan nominal maksimal" | Sedang |
| R7 | Tahu langkah berikutnya dan lama menunggu | Estimasi waktu, Cek Mutasi, Hubungi CS di layar hasil | Rendah |
| R8 | Pengalaman konsisten di semua jalur top-up | Komponen informasi saldo yang sama di e-wallet dan BCA Virtual Account | Sedang |

## Moment of truth
Saat mengetik nominal (informasi batas harus hadir) dan saat top-up gagal (kepastian status dana).
