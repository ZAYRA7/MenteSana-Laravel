<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaterialRequest;
use App\Models\Alumno;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * CRUD de material de apoyo (lecturas, videos, audios, ejercicios) del lado del psicólogo.
 */
class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $tipo = $request->query('tipo');

        $materiales = Material::with(['alumno', 'psicologo'])
            ->when($tipo && array_key_exists($tipo, Material::TIPOS), fn ($q) => $q->where('tipo', $tipo))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('material.index', compact('materiales', 'tipo'));
    }

    public function create(Request $request)
    {
        $alumnos = Alumno::orderBy('nombre')->get();
        $alumnoSeleccionado = $request->query('alumno');

        return view('material.create', compact('alumnos', 'alumnoSeleccionado'));
    }

    public function store(MaterialRequest $request): RedirectResponse
    {
        Material::create($request->validated() + ['psicologo_id' => $this->psicologoActual()->id]);

        return redirect()->route('psicologo.material.index')->with('success', 'Material compartido correctamente.');
    }

    public function show(Material $material): RedirectResponse
    {
        return redirect()->route('psicologo.material.edit', $material);
    }

    public function edit(Material $material)
    {
        $this->autorizar($material);
        $alumnos = Alumno::orderBy('nombre')->get();

        return view('material.edit', compact('material', 'alumnos'));
    }

    public function update(MaterialRequest $request, Material $material): RedirectResponse
    {
        $this->autorizar($material);
        $material->update($request->validated());

        return redirect()->route('psicologo.material.index')->with('success', 'Material actualizado.');
    }

    public function destroy(Material $material): RedirectResponse
    {
        $this->autorizar($material);
        $material->delete();

        return redirect()->route('psicologo.material.index')->with('success', 'Material eliminado.');
    }

    private function autorizar(Material $material): void
    {
        abort_unless($material->psicologo_id === null || $material->psicologo_id === $this->psicologoActual()->id, 403,
            'Solo quien compartió el material puede modificarlo.');
    }
}
