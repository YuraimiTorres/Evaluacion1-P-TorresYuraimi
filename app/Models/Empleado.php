<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;

    /**
     * Attributes allowed for mass assignment.
     */
    protected $fillable = [
        'cedula',
        'sueldo',
        'activo',
        'fecha_ingreso',
    ];

    protected $casts = [
        'sueldo' => 'decimal:2',
        'activo' => 'boolean',
        'fecha_ingreso' => 'date',
    ];
}
