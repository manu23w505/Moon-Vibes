<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Estado;

class EstadosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $estados = Estado::all();
        return view('estados.index', compact('estados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('estados.formestados');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //linea para almacenar datos del formulario
        //$estados=Estado::create($request->all());
        //return redirect('/estados')->with('status', '¡Estado registrado con éxito!');
        $estados= new Estado();
        $estados->nombre_estado = $request->nombre_estado;
        $estados->save();
        return redirect('/estados')->with('status', '¡Estado'. $estados->id . ' registrado con éxito!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $estado=Estado::findOrFail($id);
        return view('estados.edit_estados', compact('estado'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $estados=Estado::findOrFail($id);
        $estados->nombre_estado = $request->nombre_estado;
        $estados->save();
        $cadena = '¡Estado ' . $estados->id . ' actualizado con éxito!';
        $estados = DB::table('estados')->get();
        return view('estados.index', ['estados'=> $estados, 'status' => $cadena]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('estados')->where('id', $id)->delete();
        $cadena = '¡Estado ' . $id . ' eliminado con éxito!';
        $estados = DB::table('estados')->get();
        return view('estados.index', ['estados' => $estados, 'status' => $cadena]);
    }
}
