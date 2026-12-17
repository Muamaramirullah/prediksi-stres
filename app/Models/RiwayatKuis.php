<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatKuis extends Model
{
    use HasFactory;

    protected $table = 'riwayat_kuis';

    protected $fillable = [
        'user_id',
        'jenis_kuis',
        'judul_kuis',
        'jawaban',
        'skor',
        'skor_maksimal',
        'persentase',
    ];

    protected function casts(): array
    {
        return [
            'jawaban' => 'array',
            'skor' => 'integer',
            'skor_maksimal' => 'integer',
            'persentase' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}