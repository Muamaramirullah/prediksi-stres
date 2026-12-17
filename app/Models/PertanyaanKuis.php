<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PertanyaanKuis extends Model
{
    protected $table = 'pertanyaan_kuis';

    protected $fillable = [
        'kuis_id',
        'pertanyaan',
        'urutan',
    ];

    public function kuis(): BelongsTo
    {
        return $this->belongsTo(Kuis::class, 'kuis_id');
    }
}
