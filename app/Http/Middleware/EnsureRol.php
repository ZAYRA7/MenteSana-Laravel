<?php

namespace App\Http\Middleware;

use App\Models\Alumno;
use App\Models\Psicologo;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Deja pasar solo a quien inició sesión con el rol indicado (alumno o psicologo).
 * Uso en rutas: ->middleware('rol:alumno')
 */
class EnsureRol
{
    public function handle(Request $request, Closure $next, string $rol): Response
    {
        $rolSesion = $request->session()->get('rol');

        if (! $rolSesion) {
            return redirect()->route('login')->with('error', 'Inicia sesión para continuar.');
        }

        // Si entró con el otro rol, lo mandamos a su propio inicio
        if ($rolSesion !== $rol) {
            return redirect()->route($rolSesion.'.inicio');
        }

        $id = $request->session()->get('usuario_id');
        $usuario = $rol === 'alumno' ? Alumno::find($id) : Psicologo::find($id);

        // La cuenta pudo haberse borrado mientras la sesión seguía abierta
        if (! $usuario) {
            $request->session()->forget(['rol', 'usuario_id']);

            return redirect()->route('login')->with('error', 'Tu sesión ya no es válida, vuelve a entrar.');
        }

        $request->attributes->set('usuario', $usuario);
        View::share('usuario', $usuario);

        return $next($request);
    }
}
