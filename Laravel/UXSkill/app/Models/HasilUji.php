<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilUji extends Model
{
    protected $table = 'hasil_uji';

    protected $fillable = ['kode_sesi', 'profil', 'tugas', 'sus', 'skor_sus', 'masukan', 'perangkat', 'user_agent'];

    protected $casts = [
        'profil' => 'array',
        'tugas' => 'array',
        'sus' => 'array',
        'masukan' => 'array',
        'skor_sus' => 'float',
    ];

    /**
     * Skor System Usability Scale (0-100).
     * Butir ganjil: nilai - 1; butir genap: 5 - nilai; jumlah x 2,5.
     *
     * @param  array<int,int>  $jawaban  10 nilai 1-5, urut butir 1-10
     */
    public static function hitungSus(array $jawaban): float
    {
        $total = 0;
        foreach (array_values($jawaban) as $i => $nilai) {
            $total += ($i % 2 === 0) ? ($nilai - 1) : (5 - $nilai);
        }

        return $total * 2.5;
    }
}
