<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained()->onDelete('cascade');
            $table->foreignId('ekstrakurikuler_id')->constrained()->onDelete('cascade');
            $table->date('tanggal_daftar')->default(now());
            $table->enum('status', ['Menunggu', 'Diterima', 'Ditolak'])->default('Menunggu');
            $table->timestamps();

            $table->unique(['siswa_id', 'ekstrakurikuler_id']); // agar siswa tidak daftar dua kali ke ekskul yang sama
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
