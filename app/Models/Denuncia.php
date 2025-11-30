<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denuncia extends Model
{
    protected $table = 'denuncias';

    protected $fillable = [
        'titulo',
        'descripcion',
        'ubicacion',
        'estado',
        'ciudadano',
        'telefono_ciudadano',
        'fecha_registro',
    ];

    public $timestamps = true;
}
