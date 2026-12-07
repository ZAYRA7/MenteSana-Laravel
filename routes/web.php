<?php

use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\AlumnoPortalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\PsicologoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Bienvenida, registro e inicio de sesión
|--------------------------------------------------------------------------
*/
Route::get('/', [AuthController::class, 'bienvenida'])->name('bienvenida');

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login/alumno', [AuthController::class, 'loginAlumno'])->name('login.alumno');
Route::post('/login/psicologo', [AuthController::class, 'loginPsicologo'])->name('login.psicologo');

Route::get('/registro/alumno', [AuthController::class, 'registroAlumnoForm'])->name('registro.alumno');
Route::post('/registro/alumno', [AuthController::class, 'registroAlumno'])->name('registro.alumno.store');
Route::get('/registro/psicologo', [AuthController::class, 'registroPsicologoForm'])->name('registro.psicologo');
Route::post('/registro/psicologo', [AuthController::class, 'registroPsicologo'])->name('registro.psicologo.store');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Lado del alumno
|--------------------------------------------------------------------------
*/
Route::prefix('alumno')->name('alumno.')->middleware('rol:alumno')->group(function () {
    Route::get('/inicio', [AlumnoPortalController::class, 'inicio'])->name('inicio');
    Route::post('/animo', [AlumnoPortalController::class, 'guardarAnimo'])->name('animo');

    Route::get('/citas', [AlumnoPortalController::class, 'citas'])->name('citas');
    Route::get('/citas/nueva', [AlumnoPortalController::class, 'crearCita'])->name('citas.create');
    Route::post('/citas', [AlumnoPortalController::class, 'guardarCita'])->name('citas.store');
    Route::patch('/citas/{cita}/cancelar', [AlumnoPortalController::class, 'cancelarCita'])->name('citas.cancelar');

    Route::get('/eventos', [AlumnoPortalController::class, 'eventos'])->name('eventos');
    Route::post('/eventos/{evento}/asistir', [AlumnoPortalController::class, 'asistirEvento'])->name('eventos.asistir');

    Route::get('/material', [AlumnoPortalController::class, 'material'])->name('material');
});

/*
|--------------------------------------------------------------------------
| Lado del psicólogo
|--------------------------------------------------------------------------
*/
Route::prefix('psicologo')->name('psicologo.')->middleware('rol:psicologo')->group(function () {
    Route::get('/inicio', [PsicologoController::class, 'inicio'])->name('inicio');

    Route::patch('/citas/{cita}/estado', [CitaController::class, 'cambiarEstado'])->name('citas.estado');
    Route::resource('citas', CitaController::class);
    Route::resource('eventos', EventoController::class);
    Route::resource('material', MaterialController::class)->parameters(['material' => 'material']);
    Route::resource('alumnos', AlumnoController::class);
});
