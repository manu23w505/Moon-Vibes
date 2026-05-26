<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GaleriaController extends Controller
{
    public function galeria(){
        $productos=[
            ['disco'=> 'Si ayer fuera hoy',
            'precio'=>'$250',
            'tipo'=>'CD',
            'foto'=>'images/tienda/cd.jpg'],
            ['disco'=> 'A donde vamos',
            'precio'=>'$2000',
            'tipo'=>'Vinilos',
            'foto'=>'images/tienda/cd1.jpg'],
            ['disco'=> 'Ya es mañana',
            'precio'=>'$350',
            'tipo'=>'CD',
            'foto'=>'images/tienda/cd2.jpg']

        ];
        return view('galeria', ['encontrados'=>3, 'venta'=>$productos]);
    }
}
