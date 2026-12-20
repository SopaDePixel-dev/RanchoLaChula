<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
    protected $table = 'cotizacions';

    protected $fillable = [
        'fecha_evento',
        'fecha_evento_date',
        'nombre',
        'correo',
        'telefono',
        'invitados',
        'tiempo_extra',
        'extras',
        'notas',
        'disponibilidad',
        'estado',
    ];

    protected $casts = [
        'fecha_evento_date' => 'date',
    ];
}
