<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlockedDate extends Model
{
    protected $fillable = ['fecha', 'motivo', 'cotizacion_id'];

    protected $casts = [
        'fecha' => 'date',
    ];
}
