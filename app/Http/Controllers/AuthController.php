<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Psicologo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    /** Página de bienvenida: "Soy alumno" / "Soy psicólogo". */
    public function bienvenida(Request $request)
    {
        if ($redir = $this->redirigirSiYaEntro($request)) {
            return $redir;
        }

        return view('auth.bienvenida');
    }

    public function loginForm(Request $request)
    {
        if ($redir = $this->redirigirSiYaEntro($request)) {
            return $redir;
        }

        $rol = $request->query('rol') === 'psicologo' ? 'psicologo' : 'alumno';

        return view('auth.login', compact('rol'));
    }

    public function loginAlumno(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'matricula' => 'required|string|max:20',
        ]);

        $alumno = Alumno::where('matricula', trim($datos['matricula']))->first();

        if (! $alumno) {
            return back()->withInput()->withErrors([
                'matricula' => 'No encontramos esa matrícula. ¿Ya te registraste?',
            ]);
        }

        $this->iniciarSesion($request, 'alumno', $alumno->id);

        return redirect()->route('alumno.inicio')->with('success', '¡Qué gusto verte, '.$alumno->primer_nombre.'!');
    }

    public function loginPsicologo(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'clave_trabajador' => 'required|string|max:30',
        ]);

        $psicologo = Psicologo::where('clave_trabajador', trim($datos['clave_trabajador']))->first();

        if (! $psicologo) {
            return redirect()->route('login', ['rol' => 'psicologo'])->withInput()->withErrors([
                'clave_trabajador' => 'No encontramos esa clave de trabajador. ¿Ya te registraste?',
            ]);
        }

        $this->iniciarSesion($request, 'psicologo', $psicologo->id);

        return redirect()->route('psicologo.inicio')->with('success', 'Bienvenido(a) de nuevo, '.$psicologo->primer_nombre.'.');
    }

    public function registroAlumnoForm(Request $request)
    {
        if ($redir = $this->redirigirSiYaEntro($request)) {
            return $redir;
        }

        return view('auth.registro-alumno');
    }

    public function registroAlumno(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'matricula'    => 'required|string|max:20|unique:alumnos,matricula',
            'nombre'       => 'required|string|max:255',
            'edad'         => 'required|integer|between:15,99',
            'carrera'      => 'required|string|max:150',
            'cuatrimestre' => 'required|string|max:50',
            'estado_civil' => ['required', Rule::in(Alumno::ESTADOS_CIVILES)],
        ], [
            'matricula.unique' => 'Esa matrícula ya está registrada, mejor inicia sesión.',
        ]);

        $datos['matricula'] = trim($datos['matricula']);
        $alumno = Alumno::create($datos);

        $this->iniciarSesion($request, 'alumno', $alumno->id);

        return redirect()->route('alumno.inicio')->with('success', '¡Bienvenido(a) a MenteSana, '.$alumno->primer_nombre.'! Tu cuenta quedó lista.');
    }

    public function registroPsicologoForm(Request $request)
    {
        if ($redir = $this->redirigirSiYaEntro($request)) {
            return $redir;
        }

        return view('auth.registro-psicologo');
    }

    public function registroPsicologo(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre'           => 'required|string|max:255',
            'clave_trabajador' => 'required|string|max:30|unique:psicologos,clave_trabajador',
        ], [
            'clave_trabajador.unique' => 'Esa clave ya está registrada, mejor inicia sesión.',
        ]);

        $datos['clave_trabajador'] = trim($datos['clave_trabajador']);
        $psicologo = Psicologo::create($datos);

        $this->iniciarSesion($request, 'psicologo', $psicologo->id);

        return redirect()->route('psicologo.inicio')->with('success', 'Cuenta creada. ¡Bienvenido(a), '.$psicologo->primer_nombre.'!');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('bienvenida')->with('success', 'Cerraste sesión. ¡Cuídate mucho!');
    }

    private function iniciarSesion(Request $request, string $rol, int $id): void
    {
        $request->session()->regenerate();
        $request->session()->put(['rol' => $rol, 'usuario_id' => $id]);
    }

    private function redirigirSiYaEntro(Request $request): ?RedirectResponse
    {
        $rol = $request->session()->get('rol');

        return $rol ? redirect()->route($rol.'.inicio') : null;
    }
}
