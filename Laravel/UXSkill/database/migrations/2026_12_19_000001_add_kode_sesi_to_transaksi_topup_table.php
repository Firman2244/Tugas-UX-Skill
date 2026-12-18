<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menandai transaksi yang dibuat peserta di halaman uji kebergunaan (/uji). */
    public function up(): void
    {
        Schema::table('transaksi_topup', function (Blueprint $table) {
            $table->string('kode_sesi', 20)->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('transaksi_topup', function (Blueprint $table) {
            $table->dropIndex(['kode_sesi']);
            $table->dropColumn('kode_sesi');
        });
    }
};
