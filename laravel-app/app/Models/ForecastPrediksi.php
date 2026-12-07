<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForecastPrediksi extends Model
{
    protected $table = 'forecast_prediksi';

    protected $fillable = [
        'forecast_run_id',
        'kelurahan_id',
        'tanggal',
        'elevasi',
        'curah_hujan',
        'pasang_tertinggi',
        'gelombang_tertinggi',
        'jarak_pantai',
        'is_banjir',
        'probabilitas_banjir',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'elevasi' => 'decimal:6',
            'curah_hujan' => 'decimal:6',
            'pasang_tertinggi' => 'decimal:6',
            'gelombang_tertinggi' => 'decimal:6',
            'jarak_pantai' => 'decimal:6',
            'is_banjir' => 'boolean',
            'probabilitas_banjir' => 'decimal:8',
        ];
    }

    public function forecastRun(): BelongsTo
    {
        return $this->belongsTo(ForecastRun::class);
    }

    public function kelurahan(): BelongsTo
    {
        return $this->belongsTo(Kelurahan::class);
    }
}