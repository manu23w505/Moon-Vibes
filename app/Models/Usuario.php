<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class usuario extends Model
{
    protected $fillable = [
        'nombre', 'email', 'fecha_nacimiento', 'red_social', 'telefono', "foto_U"  
    ];
}
