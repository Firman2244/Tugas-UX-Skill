<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Tujuan top-up: e-wallet atau Virtual Account (R8: satu halaman Input Nominal untuk semua jalur). */
class TujuanTopup extends Model
{
    protected $table = 'tujuan_topup';

    protected $fillable = ['nama', 'jenis', 'urutan'];

    public const JENIS_EWALLET = 'ewallet';
    public const JENIS_VA = 'virtual_account';
}
