@extends('layouts.app')

@section('title', 'Inicio')

@php
    $hora = (int) now()->format('G');
    $saludo = $hora < 12 ? 'Buenos días' : ($hora < 19 ? 'Buenas tardes' : 'Buenas noches');
@endphp

@section('content')
    <!-- Saludo -->
    <div class="hero-ms p-4 p-md-5 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-md-7">
                <p class="mb-1" style="opacity: .85;">{{ ucfirst(now()->translatedFormat('l j \\d\\e F')) }}</p>
                <h1 class="fw-bold h2 mb-2">{{ $saludo }}, {{ $psicologo->primer_nombre }} 👋</h1>
                <p class="mb-0" style="opacity: .9;">
                    @if($stats['hoy'])
                        Hoy tienes {{ $stats['hoy'] }} {{ $stats['hoy'] == 1 ? 'cita' : 'citas' }} en tu agenda.
                    @else
                        Hoy no tienes citas agendadas.
                    @endif
                    @if($stats['pendientes'])
                        Hay {{ $stats['pendientes'] }} {{ $stats['pendientes'] == 1 ? 'solicitud' : 'solicitudes' }} esperando tu respuesta.
                    @endif
                </p>
            </div>
            <div class="col-md-5 d-flex flex-wrap gap-2 justify-content-md-end">
                <a href="{{ route('psicologo.citas.create') }}" class="btn btn-light text-ms fw-medium">📅 Nueva cita</a>
                <a href="{{ route('psicologo.eventos.create') }}" class="btn btn-light text-ms fw-medium">🎉 Nuevo evento</a>
                <a href="{{ route('psicologo.material.create') }}" class="btn btn-light text-ms fw-medium">📚 Compartir material</a>
            </div>
        </div>
    </div>

    <!-- Números del día -->
    <div class="row g-3 mb-4">
        @php
            $tarjetas = [
            ['📅', $stats['hoy'], 'Citas hoy', route('psicologo.citas.index')],
            ['⏳', $stats['pendientes'], 'Por confirmar', route('psicologo.citas.index', ['estado' => 'Pendiente'])],
            ['🎓', $stats['alumnos'], 'Alumnos registrados', route('psicologo.alumnos.index')],
            ['🎉', $stats['eventos'], 'Eventos próximos', route('psicologo.eventos.index')],
        ];
        @endphp
        @foreach($tarjetas as [$icono, $numero, $etiqueta, $link])
            <div class="col-6 col-lg-3">
                <a href="{{ $link }}" class="card card-ms card-hover h-100 text-decoration-none">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icono-circulo">{{ $icono }}</div>
                        <div>
                            <div class="stat-num">{{ $numero }}</div>
                            <div class="small text-muted">{{ $etiqueta }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <!-- Agenda de hoy -->
            <div class="card card-ms mb-4">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold text-ms mb-3">Agenda de hoy</h2>
                    @forelse($citasHoy as $cita)
                        <div class="d-flex align-items-center gap-3 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                            <div class="fw-bold text-ms" style="min-width: 56px;">{{ $cita->hora_corta }}</div>
                            <div class="flex-grow-1">
                                <div class="fw-medium">{{ $cita->alumno?->nombre ?? $cita->paciente }}</div>
                                @if($cita->motivo)
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($cita->motivo, 60) }}</div>
                                @endif
                            </div>
                            <span class="badge bg-{{ $cita->color_estado }} bg-opacity-10 text-{{ $cita->color_estado }}">{{ $cita->estado }}</span>
                            @if($cita->estado === 'Confirmada')
                                <form action="{{ route('psicologo.citas.estado', $cita) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="estado" value="Atendida">
                                    <button class="btn btn-sm btn-outline-ms" title="Marcar como atendida">✓ Atendida</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-3">
                            <div style="font-size: 2rem;">☕</div>
                            <p class="text-muted mb-0">Día libre de citas. Buen momento para preparar material.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Solicitudes pendientes -->
            <div class="card card-ms">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold text-ms mb-0">Solicitudes por confirmar</h2>
                        <a href="{{ route('psicologo.citas.index', ['estado' => 'Pendiente']) }}" class="small text-ms">Ver todas →</a>
                    </div>
                    @forelse($pendientes->take(5) as $cita)
                        <div class="d-flex flex-wrap align-items-center gap-2 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                            <div class="flex-grow-1">
                                <div class="fw-medium">{{ $cita->alumno?->nombre ?? $cita->paciente }}</div>
                                <div class="small text-muted">{{ ucfirst($cita->fecha->translatedFormat('D j M')) }} · {{ $cita->hora_corta }} hrs</div>
                            </div>
                            <form action="{{ route('psicologo.citas.estado', $cita) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="estado" value="Confirmada">
                                <button class="btn btn-sm btn-success">Confirmar</button>
                            </form>
                            <form action="{{ route('psicologo.citas.estado', $cita) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="estado" value="Cancelada">
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Rechazar esta solicitud?')">Rechazar</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted mb-0">🎉 Estás al día, no hay solicitudes pendientes.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <!-- Alumnos que requieren atención -->
            <div class="card card-ms mb-4">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold text-ms mb-1">Alumnos a los que conviene dar seguimiento</h2>
                    <p class="small text-muted">Según el último ánimo que registraron.</p>
                    @forelse($alumnosAtencion as $alumno)
                        <div class="d-flex align-items-center gap-3 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                            <span style="font-size: 1.6rem;">{{ $alumno->emoji_animo }}</span>
                            <div class="flex-grow-1">
                                <a href="{{ route('psicologo.alumnos.show', $alumno) }}" class="fw-medium text-decoration-none text-dark">{{ $alumno->nombre }}</a>
                                <div class="small text-muted">{{ $alumno->ultimo_animo }} · {{ $alumno->carrera }}</div>
                            </div>
                            <a href="{{ route('psicologo.citas.create', ['alumno' => $alumno->id]) }}" class="btn btn-sm btn-outline-ms">Citar</a>
                        </div>
                    @empty
                        <p class="text-muted mb-0">💜 Ningún alumno ha reportado sentirse mal últimamente.</p>
                    @endforelse
                </div>
            </div>

            <!-- Próximos eventos -->
            <div class="card card-ms">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold text-ms mb-0">Próximos eventos</h2>
                        <a href="{{ route('psicologo.eventos.index') }}" class="small text-ms">Ver todos →</a>
                    </div>
                    @forelse($proximosEventos as $evento)
                        <div class="d-flex gap-3 align-items-center py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                            <div class="text-center bg-ms-claro rounded-3 px-2 py-1" style="min-width: 54px;">
                                <div class="fw-bold text-ms">{{ $evento->fecha->format('d') }}</div>
                                <div class="small text-uppercase text-ms">{{ $evento->fecha->translatedFormat('M') }}</div>
                            </div>
                            <div class="flex-grow-1">
                                <a href="{{ route('psicologo.eventos.show', $evento) }}" class="fw-medium text-decoration-none text-dark">{{ $evento->titulo }}</a>
                                <div class="small text-muted">👥 {{ $evento->asistentes_count }} apuntados</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No hay eventos próximos.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
