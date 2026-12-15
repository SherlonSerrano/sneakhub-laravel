<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{
    /**
     * Campos que se pueden asignar de forma masiva (create / updateOrCreate).
     */
    protected $fillable = [
        'nombre',
        'pais_origen',
        'anio_fundacion',
        'sitio_web',
        'activa',
    ];

    /**
     * Conversión de tipos: activa se maneja como true/false.
     */
    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
        ];
    }
}
