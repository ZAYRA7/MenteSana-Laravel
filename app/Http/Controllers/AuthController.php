<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Mostrar el formulario de login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Procesar el login
    public function login(Request $request)
    {
        // 1. Validación básica de campos
        $request->validate([
            'rol' => 'required|in:alumno,docente',
            'identificador' => 'required|string',
            'password' => 'required|min:8',
        ], [
            'rol.required' => 'Debes seleccionar un rol.',
            'identificador.required' => 'El identificador es obligatorio.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        // 2. Validación personalizada según el rol
        if ($request->rol === 'alumno') {
            // Matrícula institucional de 10 dígitos
            if (!preg_match('/^[0-9]{10}$/', $request->identificador)) {
                return back()->withErrors(['identificador' => 'La matrícula debe ser de 10 dígitos numéricos.'])->withInput();
            }
        } else if ($request->rol === 'docente') {
            // ID de docente (mínimo 5 caracteres)
            if (strlen($request->identificador) < 5) {
                return back()->withErrors(['identificador' => 'El ID de docente no es válido.'])->withInput();
            }
        }

        // 3. LÓGICA: La contraseña debe ser igual al identificador
        if ($request->password === $request->identificador) {
            
            // Guardamos la sesión del usuario
            session([
                'autenticado' => true,
                'rol' => $request->rol,
                'identificador' => $request->identificador
            ]);

            // Redirigir según el rol
            if ($request->rol === 'alumno') {
                // Redirige a la tabla de alumnos de Karina
                return redirect()->route('alumnos.index')->with('success', '¡Bienvenido Alumno!');
            } else {
                // Redirige a la tabla de citas (Docente/Psicólogo)
                return redirect()->route('citas.index')->with('success', '¡Bienvenido Docente/Psicólogo!');
            }
        }

        // Si la contraseña no coincide con el identificador
        return back()->withErrors(['password' => 'La contraseña debe ser igual a tu matrícula o ID.'])->withInput();
    }

    // Cerrar sesión
    public function logout()
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente.');
    }
}