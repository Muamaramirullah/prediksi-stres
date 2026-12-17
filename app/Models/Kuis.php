<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kuis extends Model
{
    protected $table = 'kuis';

    protected $fillable = [
        'jenis_kuis',
        'judul',
        'kategori',
        'deskripsi',
        'durasi',
        'icon',
        'warna',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function pertanyaan(): HasMany
    {
        return $this->hasMany(PertanyaanKuis::class, 'kuis_id')
            ->orderBy('urutan');
    }
}

