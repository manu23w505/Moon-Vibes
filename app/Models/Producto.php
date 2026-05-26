<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'disco', 'artista', 'genero', 'precio', 'tipo', 'estado', 'fecha_lanzamiento', 'stock', 'fecha_ingreso_registro', 'fecha_ultima_modificacion', "foto_P"  
    ];
}
