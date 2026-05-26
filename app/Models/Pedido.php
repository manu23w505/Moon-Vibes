<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pedido extends Model
{
protected $fillable = [
    'formatos_id', 'usuarios_id', 'productos_id', 
    'artista', 'genero', 'precio', 
    'estados_id', 'notas', 'fecha_pedido'
];
}
