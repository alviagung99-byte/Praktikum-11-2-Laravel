<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materies', function (Blueprint $table) {
            $table->id();
            // Relasi ke user (guru yang membuat materi)
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('judul', 200);
            $table->string('mapel', 100);           // Mata pelajaran
            $table->text('deskripsi');
            $table->string('kelas', 20);            // Contoh: VII-A, VIII-B
            // Cover materi (gambar, opsional)
            $table->string('cover_path')->nullable();
            $table->string('cover_name')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materies');
    }
};
