<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForecastProcess extends Model
{
    protected $fillable = [
        'status',
        'pesan',
        'waktu_mulai',
        'waktu_selesai',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];
}