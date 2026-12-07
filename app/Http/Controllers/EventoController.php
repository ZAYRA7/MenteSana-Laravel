<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventoRequest;
use App\Http\Requests\UpdateEventoRequest;
use App\Models\Alumno;
use App\Models\Evento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * CRUD de eventos del lado del psicólogo. Un evento puede ser para todos
 * los alumnos o asignarse a uno en particular.
 */
class EventoController extends Controller
{
    public function index(Request $request)
    {
        $verPasados = $request->boolean('pasados');
        $hoy = today()->toDateString();

        $eventos = Evento::with(['alumno', 'psicologo'])
            ->withCount('asistentes')
            ->when($verPasados, fn ($q) => $q->whereDate('fecha', '<', $hoy)->orderByDesc('fecha'),
                fn ($q) => $q->whereDate('fecha', '>=', $hoy)->orderBy('fecha'))
            ->orderBy('hora')
            ->paginate(9)
            ->withQueryString();

        return view('eventos.index', compact('eventos', 'verPasados'));
    }

    public function create()
    {
        $alumnos = Alumno::orderBy('nombre')->get();

        return view('eventos.create', compact('alumnos'));
    }

    public function store(StoreEventoRequest $request): RedirectResponse
    {
        Evento::create($request->validated() + ['psicologo_id' => $this->psicologoActual()->id]);

        return redirect()->route('psicologo.eventos.index')->with('success', 'Evento publicado. Los alumnos ya lo pueden ver.');
    }

    public function show(Evento $evento)
    {
        $evento->load(['asistentes', 'alumno', 'psicologo']);

        return view('eventos.show', compact('evento'));
    }

    public function edit(Evento $evento)
    {
        $this->autorizar($evento);
        $alumnos = Alumno::orderBy('nombre')->get();

        return view('eventos.edit', compact('evento', 'alumnos'));
    }

    public function update(UpdateEventoRequest $request, Evento $evento): RedirectResponse
    {
        $this->autorizar($evento);
        $evento->update($request->validated());

        return redirect()->route('psicologo.eventos.index')->with('success', 'Evento actualizado correctamente.');
    }

    public function destroy(Evento $evento): RedirectResponse
    {
        $this->autorizar($evento);
        $evento->delete();

        return redirect()->route('psicologo.eventos.index')->with('success', 'Evento eliminado correctamente.');
    }

    private function autorizar(Evento $evento): void
    {
        abort_unless($evento->psicologo_id === null || $evento->psicologo_id === $this->psicologoActual()->id, 403,
            'Solo quien creó el evento puede modificarlo.');
    }
}
