<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCitaRequest;
use App\Http\Requests\UpdateCitaRequest;
use App\Models\Alumno;
use App\Models\Cita;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * CRUD de citas del lado del psicólogo: ve sus citas, las asigna a alumnos,
 * confirma, reprograma, marca como atendidas o cancela.
 */
class CitaController extends Controller
{
    public function index(Request $request)
    {
        $psicologo = $this->psicologoActual();
        $estado = $request->query('estado');

        // Sus citas + las antiguas que aún no tienen psicólogo asignado
        $mias = fn ($q) => $q->where('psicologo_id', $psicologo->id)->orWhereNull('psicologo_id');

        $citas = Cita::with('alumno')
            ->where($mias)
            ->when(in_array($estado, Cita::ESTADOS), fn ($q) => $q->where('estado', $estado))
            ->orderByDesc('fecha')->orderBy('hora')
            ->paginate(10)
            ->withQueryString();

        $conteos = Cita::where($mias)
            ->selectRaw('estado, count(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        return view('citas.index', compact('citas', 'estado', 'conteos'));
    }

    public function create(Request $request)
    {
        $alumnos = Alumno::orderBy('nombre')->get();
        $alumnoSeleccionado = $request->query('alumno');

        return view('citas.create', compact('alumnos', 'alumnoSeleccionado'));
    }

    public function store(StoreCitaRequest $request): RedirectResponse
    {
        $psicologo = $this->psicologoActual();
        $datos = $request->validated();

        if ($this->horarioOcupado($datos['fecha'], $datos['hora'])) {
            return back()->withInput()->withErrors(['hora' => 'Ya tienes otra cita a esa hora ese día.']);
        }

        $alumno = Alumno::findOrFail($datos['alumno_id']);

        Cita::create($datos + [
            'psicologo_id' => $psicologo->id,
            'paciente'     => $alumno->nombre,
            'psicologo'    => $psicologo->nombre,
        ]);

        return redirect()->route('psicologo.citas.index')->with('success', 'Cita asignada a '.$alumno->nombre.'.');
    }

    public function show(Cita $cita): RedirectResponse
    {
        return redirect()->route('psicologo.citas.edit', $cita);
    }

    public function edit(Cita $cita)
    {
        $this->autorizar($cita);
        $alumnos = Alumno::orderBy('nombre')->get();

        return view('citas.edit', compact('cita', 'alumnos'));
    }

    public function update(UpdateCitaRequest $request, Cita $cita): RedirectResponse
    {
        $this->autorizar($cita);
        $datos = $request->validated();

        if ($datos['estado'] !== 'Cancelada' && $this->horarioOcupado($datos['fecha'], $datos['hora'], $cita->id)) {
            return back()->withInput()->withErrors(['hora' => 'Ya tienes otra cita a esa hora ese día.']);
        }

        $alumno = Alumno::findOrFail($datos['alumno_id']);
        $psicologo = $this->psicologoActual();

        $cita->update($datos + [
            'psicologo_id' => $psicologo->id,
            'paciente'     => $alumno->nombre,
            'psicologo'    => $psicologo->nombre,
        ]);

        return redirect()->route('psicologo.citas.index')->with('success', 'Cita actualizada.');
    }

    /** Cambio rápido de estado desde la lista o el inicio (Confirmar / Atendida / Cancelar). */
    public function cambiarEstado(Request $request, Cita $cita): RedirectResponse
    {
        $this->autorizar($cita);

        $datos = $request->validate([
            'estado' => ['required', Rule::in(Cita::ESTADOS)],
        ]);

        $cita->update($datos + ['psicologo_id' => $this->psicologoActual()->id]);

        return back()->with('success', 'La cita de '.$cita->paciente.' ahora está '.mb_strtolower($datos['estado']).'.');
    }

    public function destroy(Cita $cita): RedirectResponse
    {
        $this->autorizar($cita);
        $cita->delete();

        return redirect()->route('psicologo.citas.index')->with('success', 'Cita eliminada.');
    }

    /** Solo el psicólogo asignado puede tocar la cita (las antiguas sin asignar las puede tomar cualquiera). */
    private function autorizar(Cita $cita): void
    {
        abort_unless($cita->psicologo_id === null || $cita->psicologo_id === $this->psicologoActual()->id, 403);
    }

    private function horarioOcupado(string $fecha, string $hora, ?int $exceptoId = null): bool
    {
        return Cita::where('psicologo_id', $this->psicologoActual()->id)
            ->whereDate('fecha', $fecha)
            ->where('hora', $hora.':00')
            ->where('estado', '!=', 'Cancelada')
            ->when($exceptoId, fn ($q) => $q->where('id', '!=', $exceptoId))
            ->exists();
    }
}
