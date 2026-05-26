<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrincipalController extends Controller
{
    public function index(){
        return view('nuevaruta');
    }
    public function listar(){
        return '
        <h1>Listado de cosas</h1>
        <ul>
            <li>uno</li>
            <li>dos</li>
            <li>tres</li>
            <li>cuatro</li>
        </ul>        
        ';
    }
    public function show($dato){
        //el . es el operador de concatenacion en php
        return "<h3>El dato ingresado es:".$dato."</h3>";
    }
    public function mostrar($nombre){
        return "<h3>El nombre es:".$nombre."</h3>";
    }
}
