<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NombresController extends Controller
{
    public function mostrarNombres(){
        $compañeros=[
            'Natalia Sanchez Covarrubias',
            'Jacqueline Duran Zuñiga',
            'Juan Pablo Cobian Naches'
        ];
        return view('nombres', ['encontrados'=>'compañeros', 'presentes'=>$compañeros]);
        }
}
