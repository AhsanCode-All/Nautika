<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProsesPrediksiTanggal extends Model
{
    protected $table = 'proses_prediksi_tanggal';

    protected $fillable = [
        'proses_prediksi_id',
        'tanggal',
        'status',
        'pesan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function prosesPrediksi(): BelongsTo
    {
        return $this->belongsTo(
            ProsesPrediksi::class,
            'proses_prediksi_id'
        );
    }
}