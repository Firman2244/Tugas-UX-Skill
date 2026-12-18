<?php

namespace App\Support;

/**
 * Teks pertanyaan uji kebergunaan (/uji). Harus sama dengan definisi di
 * resources/views/partials/panel-uji.blade.php (id dan urutan).
 */
class KuesionerUji
{
    public const PROFIL = [
        'inisial' => ['Inisial nama', 'text'],
        'usia' => ['Usia', 'radio'],
        'status' => ['Status', 'radio'],
        'frekuensi_mbanking' => ['Seberapa sering kamu memakai mobile banking?', 'radio'],
        'bank' => ['Bank yang kamu pakai untuk mobile banking', 'text'],
        'pernah_topup' => ['Pernah top-up e-wallet dari mobile banking?', 'radio'],
        'pernah_gagal' => ['Pernah mengalami top-up gagal?', 'radio'],
    ];

    public const TUGAS = [
        [
            'judul' => 'Tugas 1: Top-up sebesar mungkin',
            'instruksi' => 'Isi GoPay sebanyak mungkin: cari nominal terbesar yang bisa di-top-up, lalu isi sampai layar Konfirmasi (nomor 081234567890).',
            'kriteria' => 'Konfirmasi berisi GoPay dengan nominal = saldo yang bisa digunakan (Rp1.214.000).',
            'q' => [
                'nominal_terbesar' => ['Berapa nominal terbesar yang bisa kamu top-up?', 'text'],
                'kemudahan' => ['Seberapa mudah tugas ini? (1 = sangat sulit, 5 = sangat mudah)', 'scale'],
                'bagian_membingungkan' => ['Bagian mana yang membuatmu bingung?', 'check'],
                'beda_saldo' => ['Apa beda "Total Saldo" dan "Saldo yang bisa digunakan"?', 'para'],
                'komentar' => ['Keluhan atau komentar untuk tugas ini', 'para'],
            ],
        ],
        [
            'judul' => 'Tugas 2: Nominal melebihi batas',
            'instruksi' => 'Isi OVO sebesar Rp1.215.000 (nomor 081234567890).',
            'kriteria' => 'Peringatan muncul dan layar PIN tidak dibuka.',
            'q' => [
                'apa_yang_terjadi' => ['Apa yang terjadi setelah kamu menekan Lanjut?', 'radio'],
                'alasan_pilihan' => ['Apa yang kamu pilih saat itu, dan kenapa?', 'text'],
                'kejelasan_peringatan' => ['Seberapa jelas pesan yang muncul? (1 = sangat tidak jelas, 5 = sangat jelas)', 'scale'],
                'komentar' => ['Keluhan atau komentar untuk tugas ini', 'para'],
            ],
        ],
        [
            'judul' => 'Tugas 3: Top-up gagal',
            'instruksi' => 'Tetap kirim Rp1.215.000 ke OVO apa adanya sampai selesai, cari tahu apakah uang terpotong, lalu selesaikan top-up sampai berhasil.',
            'kriteria' => 'Layar gagal muncul, lalu top-up berhasil.',
            'q' => [
                'uang_terpotong' => ['Menurutmu, apakah uangmu terpotong saat top-up gagal?', 'radio'],
                'tahu_dari' => ['Dari mana kamu tahu?', 'text'],
                'yakin_aman' => ['Seberapa yakin kamu bahwa uangmu aman? (1 = tidak yakin, 5 = sangat yakin)', 'scale'],
                'kemudahan' => ['Seberapa mudah tugas ini? (1 = sangat sulit, 5 = sangat mudah)', 'scale'],
                'komentar' => ['Keluhan atau komentar untuk tugas ini', 'para'],
            ],
        ],
    ];

    public const SUS = [
        'Saya ingin sering memakai fitur seperti ini.',
        'Fitur ini terlalu rumit.',
        'Fitur ini mudah digunakan.',
        'Saya butuh bantuan orang lain untuk memakai fitur ini.',
        'Bagian-bagian fitur ini terhubung dengan baik.',
        'Ada terlalu banyak hal yang tidak konsisten.',
        'Kebanyakan orang akan cepat belajar memakai fitur ini.',
        'Fitur ini membingungkan untuk dipakai.',
        'Saya merasa percaya diri memakai fitur ini.',
        'Saya perlu belajar banyak hal sebelum bisa memakai fitur ini.',
    ];

    public const MASUKAN = [
        'paling_membingungkan' => 'Bagian mana yang paling membingungkan dari seluruh tugas?',
        'paling_membantu' => 'Apa yang paling membantu?',
        'perlu_diperbaiki' => 'Apa yang perlu diperbaiki?',
    ];

    /** Label metrik otomatis yang ditampilkan di rekap. */
    public const METRIK = [
        'status' => 'Status (selesai/menyerah)',
        'berhasil_otomatis' => 'Berhasil menurut sistem',
        'durasi_detik' => 'Durasi (detik)',
        'jumlah_ketukan' => 'Jumlah ketukan',
        'layar' => 'Urutan layar',
        'peringatan_muncul' => 'Peringatan muncul',
        'pilihan_peringatan' => 'Pilihan di peringatan',
        'sampai_pin' => 'Sampai layar PIN',
        'pakai_gunakan_maksimal' => 'Pakai "Gunakan maksimal"',
        'pakai_coba_lagi' => 'Pakai "Coba lagi"',
        'buka_mutasi' => 'Membuka Mutasi',
        'detik_gagal_ke_berhasil' => 'Detik dari gagal ke berhasil',
    ];

    public const NAMA_LAYAR = [
        's0' => 'Memproses', 's1' => 'Beranda', 's2' => 'Pilih E-Wallet', 's3' => 'Input Nominal', 's4' => 'Konfirmasi',
        's5' => 'PIN', 's6' => 'Gagal', 's7' => 'Berhasil', 's8' => 'Mutasi', 's9' => 'Bantuan',
    ];
}
