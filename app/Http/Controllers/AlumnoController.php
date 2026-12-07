<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlumnoRequest;
use App\Http\Requests\UpdateAlumnoRequest;
use App\Models\Alumno;
use Illuminate\Http\Request;

/**
 * CRUD de alumnos del lado del psicólogo (expedientes).
 */
class AlumnoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('buscar'));

        $alumnos = Alumno::query()
            ->when($buscar !== '', function ($q) use ($buscar) {
                $like = '%'.mb_strtolower($buscar).'%';
                $q->where(fn ($w) => $w->whereRaw('LOWER(nombre) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(matricula) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(carrera) LIKE ?', [$like]));
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('psicologo.alumnos.index', compact('alumnos', 'buscar'));
    }

    public function create()
    {
        return view('psicologo.alumnos.create');
    }

    public function store(StoreAlumnoRequest $request)
    {
        Alumno::create($request->validated());

        return redirect()->route('psicologo.alumnos.index')
            ->with('success', 'Alumno registrado exitosamente.');
    }

    public function show(Alumno $alumno)
    {
        $citas = $alumno->citas()->with('psicologoAsignado')
            ->orderByDesc('fecha')->orderByDesc('hora')
            ->get();

        return view('psicologo.alumnos.show', compact('alumno', 'citas'));
    }

    public function edit(Alumno $alumno)
    {
        return view('psicologo.alumnos.edit', compact('alumno'));
    }

    public function update(UpdateAlumnoRequest $request, Alumno $alumno)
    {
        $alumno->update($request->validated());

        return redirect()->route('psicologo.alumnos.index')
            ->with('success', 'Alumno actualizado correctamente.');
    }

    public function destroy(Alumno $alumno)
    {
        $alumno->delete();

        return redirect()->route('psicologo.alumnos.index')
            ->with('success', 'Alumno eliminado correctamente.');
    }
}
