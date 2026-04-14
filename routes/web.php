<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RemisionController;
use App\Http\Controllers\UsuarioController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/get-usuarios', [AuthController::class, 'getUsuarios'])->name('get.usuarios');

Route::get('/cambiar-contrasena', [AuthController::class, 'showCambiarContrasena'])->name('cambiar-contrasena');
Route::put('/cambiar-contrasena', [AuthController::class, 'updateContrasena'])->name('cambiar-contrasena.update');

Route::get('/listar-contrasena', [AuthController::class, 'listarContrasena'])->name('listar-contrasena');
Route::get('/actualizar-contrasena/{login}', [AuthController::class, 'actualizarContrasena'])->name('actualizar-contrasena');
Route::post('/guardar-contrasena', [AuthController::class, 'guardarContrasena'])->name('guardar-contrasena');

Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

Route::get('/remisiones', [RemisionController::class, 'index'])->name('remisiones.index');
Route::get('/remisiones/buscar', [RemisionController::class, 'buscar'])->name('remisiones.buscar');
Route::get('/remisiones/estadisticas', [RemisionController::class, 'estadisticas'])->name('remisiones.estadisticas');
Route::get('/remisiones/buscar-actualizar', [RemisionController::class, 'buscarActualizar'])->name('remisiones.buscar-actualizar');
Route::get('/remisiones/crear-usuario', [RemisionController::class, 'crearUsuarioRemision'])->name('remisiones.crear-usuario');
Route::post('/remisiones/crear-usuario', [RemisionController::class, 'crearUsuarioRemision'])->name('remisiones.crear-usuario.store');
Route::get('/remisiones/create', [RemisionController::class, 'create'])->name('remisiones.create');
Route::post('/remisiones', [RemisionController::class, 'store'])->name('remisiones.store');
Route::get('/remisiones/{id}', [RemisionController::class, 'show'])->name('remisiones.show');
Route::get('/remisiones/{id}/edit', [RemisionController::class, 'edit'])->name('remisiones.edit');
Route::put('/remisiones/{id}', [RemisionController::class, 'update'])->name('remisiones.update');
Route::delete('/remisiones/{id}', [RemisionController::class, 'destroy'])->name('remisiones.destroy');

Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
Route::get('/usuarios/create', [UsuarioController::class, 'create'])->name('usuarios.create');
Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
Route::get('/usuarios/{id}/edit', [UsuarioController::class, 'edit'])->name('usuarios.edit');
Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');
Route::get('/usuarios/{id}', [UsuarioController::class, 'show'])->name('usuarios.show');
Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
Route::get('/usuarios/buscar', [UsuarioController::class, 'buscar'])->name('usuarios.buscar');