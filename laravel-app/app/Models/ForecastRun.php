<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ForecastRun extends Model
{
    protected $table = 'forecast_runs';

    protected $fillable = [
        'waktu_pengambilan',
        'tanggal_mulai',
        'tanggal_akhir',
        'model_versi',
        'status',
        'total_data',
        'pesan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_pengambilan' => 'datetime',
            'tanggal_mulai' => 'date',
            'tanggal_akhir' => 'date',
            'total_data' => 'integer',
        ];
    }

    public function prediksi(): HasMany
    {
        return $this->hasMany(ForecastPrediksi::class);
    }
}