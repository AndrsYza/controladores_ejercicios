<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    /** @use HasFactory<\Database\Factories\UsuarioFactory> */
    use HasFactory;

    protected $fillable = [

        'nombre_completo',
        'email',
        'telefono',
        'direccion',
        'ciudad',
        'pais',
        'fecha_nacimiento'
    ];

}
