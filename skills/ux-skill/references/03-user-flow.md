# Tahap 3: User Flow

Gambarkan dengan Mermaid agar tampil di GitHub.

```mermaid
flowchart TD
    A[Start] --> B[Langkah]
    B -->|Kondisi error| C[Peringatan]
    C --> B
    B --> D{Hasil}
    D -->|Gagal| E[Layar gagal]
    E --> B
    D -->|Berhasil| F[Selesai]
```

## Cek
- Ada jalur sukses, jalur error (pencegahan), dan jalur pemulihan (setelah gagal).
- Setiap simpul punya layar di wireframe.

## Hasil di repositori ini
- Alur PRD: README bagian 4. Alur purwarupa (termasuk "Tetap lanjutkan"): `UX-SPEC.md` bagian 5.
- Bila alur pada purwarupa berbeda dari PRD, catat perbedaannya di kesenjangan `UX-SPEC.md`.
