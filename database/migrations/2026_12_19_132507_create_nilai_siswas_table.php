<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_siswas', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel materies
            $table->foreignId('materi_id')->constrained('materies')->cascadeOnDelete();
            // Relasi ke tabel users (siswa)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('nilai', 5, 2);         // Nilai 0.00 – 100.00
            $table->string('keterangan')->nullable();
            $table->timestamps();

            // Satu siswa hanya punya satu nilai per materi
            $table->unique(['materi_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_siswas');
    }
};
