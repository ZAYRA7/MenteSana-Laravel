@extends('layouts.app')

@section('title', $alumno->nombre)

@section('content')
    <a href="{{ route('psicologo.alumnos.index') }}" class="small text-ms text-decoration-none">← Volver a alumnos</a>

    <div class="row g-4 mt-1">
        <div class="col-lg-4">
            <div class="card card-ms">
                <div class="card-body p-4 text-center">
                    <div class="icono-circulo mx-auto mb-2" style="width:80px;height:80px;font-size:2.4rem;">{{ $alumno->emoji_animo }}</div>
                    <h2 class="h4 fw-bold text-ms mb-0">{{ $alumno->nombre }}</h2>
                    <p class="text-muted">{{ $alumno->matricula }}</p>
                    <ul class="list-unstyled text-start small mb-3">
                        <li class="py-1 border-bottom"><strong>Carrera:</strong> {{ $alumno->carrera }}</li>
                        <li class="py-1 border-bottom"><strong>Cuatrimestre:</strong> {{ $alumno->cuatrimestre }}°</li>
                        <li class="py-1 border-bottom"><strong>Edad:</strong> {{ $alumno->edad ?? '—' }}</li>
                        <li class="py-1 border-bottom"><strong>Estado civil:</strong> {{ $alumno->estado_civil ?? '—' }}</li>
                        <li class="py-1"><strong>Último ánimo:</strong> {{ $alumno->ultimo_animo ?? 'Sin registrar' }}</li>
                    </ul>
                    <div class="d-grid gap-2">
                        <a href="{{ route('psicologo.citas.create', ['alumno' => $alumno->id]) }}" class="btn btn-ms">📅 Asignar cita</a>
                        <a href="{{ route('psicologo.material.create', ['alumno' => $alumno->id]) }}" class="btn btn-outline-ms">📚 Compartirle material</a>
                        <a href="{{ route('psicologo.alumnos.edit', $alumno) }}" class="btn btn-outline-primary">Editar datos</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-ms">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold text-ms mb-3">Historial de citas</h3>
                    @forelse($citas as $cita)
                        <div class="d-flex flex-wrap gap-2 align-items-center py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                            <div style="min-width: 130px;" class="fw-medium">{{ $cita->fecha->format('d/m/Y') }} · {{ $cita->hora_corta }}</div>
                            <div class="flex-grow-1 small text-muted">
                                {{ $cita->psicologoAsignado?->nombre ?? $cita->psicologo }}
                                @if($cita->motivo) — {{ \Illuminate\Support\Str::limit($cita->motivo, 70) }} @endif
                            </div>
                            <span class="badge bg-{{ $cita->color_estado }} bg-opacity-10 text-{{ $cita->color_estado }}">{{ $cita->estado }}</span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Este alumno aún no tiene citas.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
