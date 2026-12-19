<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiSiswa extends Model
{
    protected $table = 'nilai_siswas';

    protected $fillable = [
        'materi_id', 'user_id', 'nilai', 'keterangan',
    ];

    // Relasi ke materi
    public function materi(): BelongsTo
    {
        return $this->belongsTo(Materi::class);
    }

    // Relasi ke siswa
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
