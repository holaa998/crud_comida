<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Platillo extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'categoria',
        'disponible',
        'tiempo_preparacion',
    ];

    protected $casts = [
        'disponible' => 'boolean',
        'precio'     => 'float',
    ];
}