<?php

namespace Database\Seeders;

use App\Models\Rekening;
use App\Models\TujuanTopup;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data simulasi purwarupa v0.5.0. Angka saldo minimal dan biaya admin hanya contoh;
     * aturan sebenarnya ditetapkan bank.
     */
    public function run(): void
    {
        Rekening::updateOrCreate(
            ['nomor_rekening' => '0000004521'],
            [
                'nama_pemilik' => 'Farrel Abimanyu',
                'jenis' => 'Rekening Tabungan',
                'total_saldo' => 1265000,
                'saldo_minimal' => 50000,
                'biaya_admin' => 1000,
            ]
        );

        foreach (['GoPay', 'OVO', 'DANA', 'ShopeePay'] as $i => $nama) {
            TujuanTopup::updateOrCreate(['nama' => $nama], ['jenis' => TujuanTopup::JENIS_EWALLET, 'urutan' => $i + 1]);
        }

        TujuanTopup::updateOrCreate(['nama' => 'BCA Virtual Account'], ['jenis' => TujuanTopup::JENIS_VA, 'urutan' => 99]);
    }
}
