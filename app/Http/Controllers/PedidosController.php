<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pedido;

class PedidosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pedidos = Pedido::all();
        return view('pedidos.index', compact('pedidos'));
    }

    /**
     * Show the form for creating a new resource.
     */
// Para el formulario de NUEVO pedido
public function create()
{
    $productos = DB::table('productos')->get();
    $usuarios = DB::table('usuarios')->get();
    $formatos = DB::table('formatos')->get(); // Opcional si tienes tabla de formatos
    return view('pedidos.formularioc', compact('productos', 'usuarios', 'formatos'));
}


    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $disco = DB::table('productos')->where('id', $request->productos_id)->first();

    if (!$disco) {
        return back()->with('error', 'El disco seleccionado no existe.');
    }
    $pedido = new Pedido();
    $pedido->productos_id = $request->productos_id;
    $pedido->usuarios_id  = $request->usuarios_id;
    $pedido->formatos_id  = $request->formatos_id;
    $pedido->estados_id   = $request->estados_id;
    $pedido->fecha_pedido = $request->fecha_pedido;
    $pedido->notas        = $request->notas ?? 'Sin notas';
    $pedido->artista      = $disco->artista;
    $pedido->genero       = $disco->genero;
    $pedido->precio       = $disco->precio;
    $pedido->save();

    return redirect('/pedidos')->with('status', '¡Pedido de ' . $disco->artista . ' registrado!');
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
    $pedido = Pedido::findOrFail($id);
    $productos = DB::table('productos')->get(); // Trae la lista de discos disponibles
    $usuarios = DB::table('usuarios')->get();
    return view('pedidos.edit_pedidos', compact('pedido', 'productos', 'usuarios'));
}

public function update(Request $request, string $id)
{
    $pedido = Pedido::findOrFail($id);
    $pedido->update($request->all());

    return redirect('/pedidos')->with('status', '¡Pedido ' . $id . ' actualizado con éxito!');
}

public function destroy(string $id)
{
    $pedido = Pedido::findOrFail($id);
    $pedido->delete();

    return redirect('/pedidos')->with('status', '¡Pedido eliminado!');
}
}
