<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Cita;
use App\Models\Evento;
use App\Models\Material;
use App\Models\Psicologo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Todo lo que ve y hace el alumno: inicio, sus citas, eventos y material.
 */
class AlumnoPortalController extends Controller
{
    public function inicio()
    {
        $alumno = $this->alumnoActual();
        $hoy = today()->toDateString();

        $proximaCita = $alumno->citas()
            ->with('psicologoAsignado')
            ->whereIn('estado', ['Pendiente', 'Confirmada'])
            ->whereDate('fecha', '>=', $hoy)
            ->orderBy('fecha')->orderBy('hora')
            ->first();

        $eventos = Evento::paraAlumno($alumno->id)
            ->whereDate('fecha', '>=', $hoy)
            ->orderBy('fecha')->orderBy('hora')
            ->take(3)->get();

        $materiales = Material::paraAlumno($alumno->id)
            ->latest()->take(3)->get();

        $asistire = $alumno->eventosAsistire()->pluck('eventos.id')->all();

        return view('alumno.inicio', compact('alumno', 'proximaCita', 'eventos', 'materiales', 'asistire'));
    }

    public function guardarAnimo(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'ultimo_animo' => ['required', Rule::in(array_keys(Alumno::ANIMOS))],
        ]);

        $this->alumnoActual()->update($datos);

        return redirect()->route('alumno.inicio')->with('success', 'Gracias por contarnos cómo te sientes. 💜');
    }

    // ---------- Citas ----------

    public function citas(Request $request)
    {
        $alumno = $this->alumnoActual();

        $citas = $alumno->citas()
            ->with('psicologoAsignado')
            ->orderByDesc('fecha')->orderByDesc('hora')
            ->paginate(10);

        return view('alumno.citas.index', compact('citas'));
    }

    public function crearCita()
    {
        $psicologos = Psicologo::orderBy('nombre')->get();

        return view('alumno.citas.create', compact('psicologos'));
    }

    public function guardarCita(Request $request): RedirectResponse
    {
        $alumno = $this->alumnoActual();

        $datos = $request->validate([
            'psicologo_id' => 'required|exists:psicologos,id',
            'fecha'        => 'required|date|after_or_equal:today',
            'hora'         => 'required|date_format:H:i',
            'motivo'       => 'nullable|string|max:1000',
        ]);

        if ($this->horarioOcupado($datos['psicologo_id'], $datos['fecha'], $datos['hora'])) {
            return back()->withInput()->withErrors([
                'hora' => 'Ese horario ya está ocupado con este psicólogo. Prueba otra hora.',
            ]);
        }

        $psicologo = Psicologo::findOrFail($datos['psicologo_id']);

        Cita::create($datos + [
            'alumno_id' => $alumno->id,
            'paciente'  => $alumno->nombre,
            'psicologo' => $psicologo->nombre,
            'estado'    => 'Pendiente',
        ]);

        return redirect()->route('alumno.citas')->with('success', 'Solicitaste tu cita. Te avisaremos aquí cuando el psicólogo la confirme.');
    }

    public function cancelarCita(Cita $cita): RedirectResponse
    {
        abort_unless($cita->alumno_id === $this->alumnoActual()->id, 403);

        if (! in_array($cita->estado, ['Pendiente', 'Confirmada'])) {
            return back()->with('error', 'Esta cita ya no se puede cancelar.');
        }

        $cita->update(['estado' => 'Cancelada']);

        return back()->with('success', 'Cancelaste tu cita. Puedes agendar otra cuando quieras.');
    }

    // ---------- Eventos ----------

    public function eventos()
    {
        $alumno = $this->alumnoActual();

        $eventos = Evento::paraAlumno($alumno->id)
            ->whereDate('fecha', '>=', today()->toDateString())
            ->withCount('asistentes')
            ->orderBy('fecha')->orderBy('hora')
            ->paginate(9);

        $asistire = $alumno->eventosAsistire()->pluck('eventos.id')->all();

        return view('alumno.eventos', compact('eventos', 'asistire'));
    }

    public function asistirEvento(Evento $evento): RedirectResponse
    {
        $alumno = $this->alumnoActual();

        abort_unless($evento->alumno_id === null || $evento->alumno_id === $alumno->id, 403);

        $resultado = $alumno->eventosAsistire()->toggle($evento->id);

        $mensaje = count($resultado['attached'])
            ? '¡Listo! Te apuntaste a "'.$evento->titulo.'".'
            : 'Ya no estás apuntado a "'.$evento->titulo.'".';

        return back()->with('success', $mensaje);
    }

    // ---------- Material ----------

    public function material(Request $request)
    {
        $alumno = $this->alumnoActual();
        $tipo = $request->query('tipo');

        $materiales = Material::paraAlumno($alumno->id)
            ->with('psicologo')
            ->when($tipo && array_key_exists($tipo, Material::TIPOS), fn ($q) => $q->where('tipo', $tipo))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('alumno.material', compact('materiales', 'tipo'));
    }

    private function horarioOcupado(int|string $psicologoId, string $fecha, string $hora): bool
    {
        return Cita::where('psicologo_id', $psicologoId)
            ->whereDate('fecha', $fecha)
            ->where('hora', $hora.':00')
            ->where('estado', '!=', 'Cancelada')
            ->exists();
    }
}
