<?php

use App\Http\Controllers\EventoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\HerramientaController;
use App\Http\Controllers\AuthController; // <-- Importante agregar esto

// ==========================================
// RUTAS DE AUTENTICACIÓN (LOGIN)
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Redirigir la raíz al login (en lugar de a citas)
Route::get('/', function () {
    return redirect()->route('login');
});

// ==========================================
// RUTAS PROTEGIDAS (Solo si hay sesión iniciada)
// ==========================================
// Nota: Para que esto funcione, debes tener el middleware de sesión. 
// Si aún no lo has creado, por ahora deja las rutas abiertas para probar el login.

Route::resource('citas', CitaController::class);

Route::resource('psicologo/alumnos', AlumnoController::class);

Route::resource('psicologo/horarios', HorarioController::class)
    ->names('psicologo.horarios');

Route::resource('alumno/eventos', EventoController::class)
    ->parameters(['eventos' => 'evento'])
    ->names('eventos');

Route::resource('alumno/herramientas', HerramientaController::class)
    ->parameters(['herramientas' => 'herramienta'])
    ->names('herramientas');