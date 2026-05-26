<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductosController; // Asegúrate de importar tus controladores
use App\Http\Controllers\PedidosController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\FromatosController;
use App\Http\Controllers\EstadosController;
use Illuminate\Support\Facades\Route;

// Ahora la raíz pide login y te manda al welcome
Route::get('/', function () {
    return view('welcome');
})->middleware(['auth']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// TODO lo que esté aquí adentro pedirá sesión iniciada
Route::middleware('auth')->group(function () {
    // Rutas del Perfil (las dejó Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

// --- RUTAS PROTEGIDAS POR LOGIN ---
    
    // PRODUCTOS
    Route::get('/productos', [App\Http\Controllers\ProductosController::class, 'index']);
    Route::get('/productos/insertar', [App\Http\Controllers\ProductosController::class, 'create']);
    Route::post('/productos/save', [App\Http\Controllers\ProductosController::class, 'store']);
    Route::get('/productos/editar/{id}', [App\Http\Controllers\ProductosController::class, 'edit']);
    Route::post('/productos/update/{id}', [App\Http\Controllers\ProductosController::class, 'update']);
    Route::get('/productos/eliminar/{id}', [App\Http\Controllers\ProductosController::class, 'destroy']);

    // PEDIDOS
    Route::get('/pedidos', [App\Http\Controllers\PedidosController::class, 'index']);
    Route::get('/pedidos/insertar', [App\Http\Controllers\PedidosController::class, 'create']);
    Route::post('/pedidos/save', [App\Http\Controllers\PedidosController::class, 'store']);
    Route::get('/pedidos/editar/{id}', [App\Http\Controllers\PedidosController::class, 'edit']);
    Route::post('/pedidos/update/{id}', [App\Http\Controllers\PedidosController::class, 'update']);
    Route::delete('/pedidos/eliminar/{id}', [App\Http\Controllers\PedidosController::class, 'destroy']);
    

    // RUTAS PARA COMUNIDAD (USUARIOS)
    Route::get('/usuarios', [App\Http\Controllers\UsuariosController::class, 'index']);
    Route::get('/usuarios/insertar', [App\Http\Controllers\UsuariosController::class, 'create']);
    Route::post('/usuarios/save', [App\Http\Controllers\UsuariosController::class, 'store']);
    Route::get('/usuarios/editar/{id}', [App\Http\Controllers\UsuariosController::class, 'edit']);
    Route::post('/usuarios/update/{id}', [App\Http\Controllers\UsuariosController::class, 'update']);
    Route::get('/usuarios/eliminar/{id}', [App\Http\Controllers\UsuariosController::class, 'destroy']);

    // FORMATOS Y ESTADOS
    Route::get('/formatos', [App\Http\Controllers\FromatosController::class, 'index']);
    Route::get('/formatos/insertar', [App\Http\Controllers\FromatosController::class, 'create']);
    Route::post('/formatos/save', [App\Http\Controllers\FromatosController::class, 'store']);
    Route::get('/formatos/editar/{id}', [App\Http\Controllers\FromatosController::class, 'edit']);
    Route::post('/formatos/update/{id}', [App\Http\Controllers\FromatosController::class, 'update']);
    Route::get('/formatos/eliminar/{id}', [App\Http\Controllers\FromatosController::class, 'destroy']);

    // RUTAS PARA ESTADOS
    Route::get('/estados', [App\Http\Controllers\EstadosController::class, 'index']);
    Route::get('/estados/insertar', [App\Http\Controllers\EstadosController::class, 'create']);
    Route::post('/estados/save', [App\Http\Controllers\EstadosController::class, 'store']);
    Route::get('/estados/editar/{id}', [App\Http\Controllers\EstadosController::class, 'edit']);
    Route::post('/estados/update/{id}', [App\Http\Controllers\EstadosController::class, 'update']);
    Route::get('/estados/eliminar/{id}', [App\Http\Controllers\EstadosController::class, 'destroy']);

});

require __DIR__.'/auth.php';