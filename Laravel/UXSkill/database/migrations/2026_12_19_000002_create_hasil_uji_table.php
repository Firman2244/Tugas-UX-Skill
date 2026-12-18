<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Hasil uji kebergunaan: profil, metrik otomatis per tugas, jawaban kuesioner, dan SUS. */
    public function up(): void
    {
        Schema::create('hasil_uji', function (Blueprint $table) {
            $table->id();
            $table->string('kode_sesi', 20)->unique();
            $table->json('profil');
            $table->json('tugas');
            $table->json('sus');
            $table->decimal('skor_sus', 5, 1)->nullable();
            $table->json('masukan')->nullable();
            $table->string('perangkat', 30)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_uji');
    }
};
