<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tujuan_topup', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50)->unique();
            $table->string('jenis', 20);   // ewallet | virtual_account
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tujuan_topup');
    }
};
