<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Materi extends Model
{
    protected $table = 'materies';

    protected $fillable = [
        'user_id', 'judul', 'mapel', 'deskripsi', 'kelas',
        'cover_path', 'cover_name',
    ];

    // Sembunyikan path fisik, tampilkan URL saja
    protected $hidden = ['cover_path'];

    protected $appends = ['cover_url'];

    // Relasi: materi dimiliki satu guru
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: materi memiliki banyak nilai siswa
    public function nilaiSiswas(): HasMany
    {
        return $this->hasMany(NilaiSiswa::class);
    }

    // URL cover, null jika tidak ada
    protected function coverUrl(): Attribute
    {
        return Attribute::get(
            fn (): ?string => $this->cover_path
                ? url("/api/materies/{$this->id}/cover")
                : null
        );
    }
}
