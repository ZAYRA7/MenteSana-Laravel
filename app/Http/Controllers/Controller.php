<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Psicologo;

abstract class Controller
{
    /** Alumno con sesión iniciada (lo carga el middleware rol:alumno). */
    protected function alumnoActual(): Alumno
    {
        return request()->attributes->get('usuario');
    }

    /** Psicólogo con sesión iniciada (lo carga el middleware rol:psicologo). */
    protected function psicologoActual(): Psicologo
    {
        return request()->attributes->get('usuario');
    }
}
