<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Formato;


class FromatosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $formatos = Formato::all();
        return view('formatos.index', compact('formatos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('formatos.formformatos');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //linea para almacenar datos del formulario
        //$formato=Formato::create($request->all());
        //return redirect('/formatos')->with('status', '¡Formato' . $formato->id . ' registrado con éxito!');
        $formato= new Formato();
        $formato->nomformato = $request->nomformato;
        $formato->save();
        return redirect('/formatos')->with('status', '¡Formato' . $formato->id . ' registrado con éxito!');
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
        $formato=Formato::findOrFail($id);
        return view('formatos.edit_formatos', compact('formato'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $formato=Formato::findOrFail($id);
        $formato->nomformato = $request->nomformato;
        $formato->save();
        $cadena = '¡Formato' . $formato->id . ' actualizado con éxito!';
        $formato =DB::table('formatos')->get();
        return view('formatos.index', ['formatos' => $formato, 'status' => $cadena]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('formatos')->where('id', $id)->delete();
        $cadena = '¡Formato' . $id . ' eliminado con éxito!';
        $formato =DB::table('formatos')->get();
        return view('formatos.index', ['formatos' => $formato, 'status' => $cadena]);
    }
}
