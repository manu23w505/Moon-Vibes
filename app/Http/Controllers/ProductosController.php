<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Producto;

class ProductosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::all();
        return view('productos.index', compact('productos'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('productos.formularioa');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //linea para almacenar datos del formulario
        //$productos=Producto::create($request->all());
        //return redirect('/productos')->with('status', '¡Producto' . $productos->id . ' registrado con éxito!');
        $productos= new Producto();
        $productos->disco = $request->disco;
        $productos->artista = $request->artista;
        $productos->genero = $request->genero;
        $productos->precio = $request->precio;
        $productos->tipo = $request->tipo;
        $productos->estado = $request->estado;
        $productos->fecha_lanzamiento = $request->fecha_lanzamiento;
        $productos->stock = $request->stock;
        $productos->fecha_ingreso_registro = $request->fecha_ingreso_registro;
        $productos->fecha_ultima_modificacion = $request->fecha_ultima_modificacion;
        //funciones para tratar la imagen
        $file=$request->file('foto_P');
        $nombreFoto=time().'_'.$file->getClientOriginalName();
        $productos->foto_P='images/productos/'.$nombreFoto;
        $file->move(public_path('images/productos/'),$nombreFoto);
        $productos->save();
        return redirect('/productos')->with('status', '¡Producto'. $productos->id . ' registrado con éxito!');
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
        $productos=Producto::findOrFail($id);
        return view('productos.edit_productos', compact('productos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $producto=Producto::findOrFail($id);
        $producto->disco = $request->disco;
        $producto->artista = $request->artista;
        $producto->genero = $request->genero;
        $producto->precio = $request->precio;
        $producto->tipo = $request->tipo;
        $producto->estado = $request->estado;
        $producto->fecha_lanzamiento = $request->fecha_lanzamiento;
        $producto->stock = $request->stock;
        $producto->fecha_ingreso_registro = $request->fecha_ingreso_registro;
        $producto->fecha_ultima_modificacion = $request->fecha_ultima_modificacion;
         if ($request->hasFile('foto_P')) {
        // 1. Borrar la anterior del servidor (opcional pero recomendado)
        if ($producto->foto_P && file_exists(public_path($producto->foto_P))) {
            unlink(public_path($producto->foto_P));
        }

        // 2. Guardar la nueva
        $file = $request->file('foto_P');
        $nombreFoto = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images/productos/'), $nombreFoto);
        
        // 3. Guardar la ruta en la DB
        $producto->foto_P = 'images/productos/' . $nombreFoto;
    }

    $producto->save();

    return redirect('/productos')->with('status', '¡Producto actualizado con éxito!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('productos')->where('id', $id)->delete();
        $cadena = '¡Producto ' . $id . ' eliminado con éxito!';
        $productos = DB::table('productos')->get();
        return view('productos.index', ['productos' => $productos, 'status' => $cadena]);
    }
}
