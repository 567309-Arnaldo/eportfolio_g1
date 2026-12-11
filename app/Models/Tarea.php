<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $fillable = [
        'fecha_apertura',
        'fecha_cierre',
        'archivo',
        'observaciones',
    ];
    protected function casts(): array
    {
        return [
            'fecha_apertura' => 'datetime',
            'fecha_cierre' => 'datetime',
            'activo' => 'boolean',
        ];
    }
}
