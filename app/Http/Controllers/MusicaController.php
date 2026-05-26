<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MusicaController extends Controller
{
    public function mostrarDatos(){
        //codigo para definir el arreglo
        $vinilos=[
            'Si Ayer Fuera Hoy',
            'Balas Perdidas',
            'Ya Es Mañana',
            'A Donde Vamos'
        ];
        return view('lista',['disponibles'=>'Venta', 'vender'=>$vinilos]);
    }
}
