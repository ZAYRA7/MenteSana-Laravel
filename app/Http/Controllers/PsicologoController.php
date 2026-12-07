<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Cita;
use App\Models\Evento;

class PsicologoController extends Controller
{
    /** Panel de inicio del psicólogo. */
    public function inicio()
    {
        $psicologo = $this->psicologoActual();
        $hoy = today()->toDateString();

        $citasHoy = $psicologo->citas()
            ->with('alumno')
            ->whereDate('fecha', $hoy)
            ->where('estado', '!=', 'Cancelada')
            ->orderBy('hora')
            ->get();

        $pendientes = $psicologo->citas()
            ->with('alumno')
            ->where('estado', 'Pendiente')
            ->whereDate('fecha', '>=', $hoy)
            ->orderBy('fecha')->orderBy('hora')
            ->get();

        $alumnosAtencion = Alumno::whereIn('ultimo_animo', Alumno::ANIMOS_ALERTA)
            ->orderByDesc('updated_at')
            ->take(6)
            ->get();

        $stats = [
            'hoy'        => $citasHoy->count(),
            'pendientes' => $pendientes->count(),
            'alumnos'    => Alumno::count(),
            'eventos'    => Evento::whereDate('fecha', '>=', $hoy)->count(),
        ];

        $proximosEventos = Evento::whereDate('fecha', '>=', $hoy)
            ->withCount('asistentes')
            ->orderBy('fecha')->orderBy('hora')
            ->take(3)->get();

        return view('psicologo.inicio', compact('psicologo', 'citasHoy', 'pendientes', 'alumnosAtencion', 'stats', 'proximosEventos'));
    }
}
