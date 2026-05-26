<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Usuario;

class UsuariosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuarios = Usuario::all();
        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('usuarios.formulariou');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //linea para almacenar datos del formulario
        //$usuarios=Usuario::create($request->all());
        $usuarios= new Usuario();
        $usuarios->nombre = $request->nombre;
        $usuarios->email = $request->email;
        $usuarios->fecha_nacimiento = $request->fecha_nacimiento;
        $usuarios->red_social = $request->red_social;
        $usuarios->telefono = $request->telefono;
        //funciones para tratar la imagen
        $file=$request->file('foto_U');
        $nombreFoto=time().'_'.$file->getClientOriginalName();
        $usuarios->foto_U='images/usuarios/'.$nombreFoto;
        $file->move(public_path('images/usuarios/'),$nombreFoto);
        $usuarios->save();
        return redirect('/usuarios')->with('status', '¡Usuario'. $usuarios->id . ' registrado con éxito!');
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
        $usuario=Usuario::findOrFail($id);
        return view('usuarios.edit_usuarios', compact('usuario'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $usuario = Usuario::findOrFail($id);
    $usuario->nombre = $request->nombre;
    $usuario->email = $request->email;
    $usuario->fecha_nacimiento = $request->fecha_nacimiento;
    $usuario->red_social = $request->red_social;
    $usuario->telefono = $request->telefono;
 if ($request->hasFile('foto_U')) {
        // 1. Borrar la anterior del servidor (opcional pero recomendado)
        if ($usuario->foto_U && file_exists(public_path($usuario->foto_U))) {
            unlink(public_path($usuario->foto_U));
        }

        // 2. Guardar la nueva
        $file = $request->file('foto_U');
        $nombreFoto = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images/usuarios/'), $nombreFoto);
        
        // 3. Guardar la ruta en la DB
        $usuario->foto_U = 'images/usuarios/' . $nombreFoto;
    }

    $usuario->save();

    return redirect('/usuarios')->with('status', '¡Usuario actualizado con éxito!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('usuarios')->where('id', $id)->delete();
        $cadena = '¡Usuario ' . $id . ' eliminado con éxito!';
        $usuarios = DB::table('usuarios')->get();
        return view('usuarios.index', ['usuarios' => $usuarios, 'status' => $cadena]);
    }
}
