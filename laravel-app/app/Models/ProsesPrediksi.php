<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProsesPrediksi extends Model
{
    protected $table = 'proses_prediksis';

    protected $fillable = [
        'tanggal_mulai',
        'tanggal_akhir',
        'total_tanggal',
        'tanggal_selesai',
        'total_berhasil',
        'total_gagal',
        'status',
        'pesan',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_akhir' => 'date',
            'total_tanggal' => 'integer',
            'tanggal_selesai' => 'integer',
            'total_berhasil' => 'integer',
            'total_gagal' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}