@extends('layouts.app')

@section('title', 'Inicio')

@php
    $hora = (int) now()->format('G');
    $saludo = $hora < 12 ? 'Buenos días' : ($hora < 19 ? 'Buenas tardes' : 'Buenas noches');

    $consejos = [
        'Motivado'  => '¡Qué buena energía! Aprovéchala para avanzar en eso que tenías pendiente.',
        'Estable'   => 'Vas bien. Date un momento hoy para algo que disfrutes.',
        'Estresado' => 'Prueba la respiración 4-7-8: inhala 4 s, sostén 7 s y exhala 8 s. Repite 4 veces.',
        'Ansioso'   => 'Intenta el ejercicio 5-4-3-2-1: nombra 5 cosas que ves, 4 que tocas, 3 que oyes, 2 que hueles y 1 que saboreas.',
        'Triste'    => 'Está bien no estar bien. Hablar ayuda: agenda una cita, aquí estamos para escucharte.',
    ];
@endphp

@section('content')
    <!-- Saludo -->
    <div class="hero-ms p-4 p-md-5 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-md-8">
                <p class="mb-1" style="opacity: .85;">{{ ucfirst(now()->translatedFormat('l j \\d\\e F')) }}</p>
                <h1 class="fw-bold h2 mb-2">{{ $saludo }}, {{ $alumno->primer_nombre }} 👋</h1>
                <p class="mb-0" style="opacity: .9;">{{ $alumno->carrera }} · {{ $alumno->cuatrimestre }}° cuatrimestre</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('alumno.citas.create') }}" class="btn btn-light btn-lg fw-medium text-ms">📅 Agendar una cita</a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Columna izquierda -->
        <div class="col-lg-8">
            <!-- Check-in de ánimo -->
            <div class="card card-ms mb-4">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold text-ms mb-1">¿Cómo te sientes hoy?</h2>
                    <p class="text-muted small mb-3">Toca la opción que más se parezca a tu día. Tu psicólogo podrá darte seguimiento.</p>
                    <form action="{{ route('alumno.animo') }}" method="POST" class="d-flex flex-wrap gap-2">
                        @csrf
                        @foreach(\App\Models\Alumno::ANIMOS as $animo => $emoji)
                            <button type="submit" name="ultimo_animo" value="{{ $animo }}"
                                    class="btn btn-outline-ms flex-fill py-2 {{ $alumno->ultimo_animo === $animo ? 'active fw-bold' : '' }}">
                                <span class="d-block" style="font-size: 1.8rem;">{{ $emoji }}</span>
                                <span class="small">{{ $animo }}</span>
                            </button>
                        @endforeach
                    </form>

                    @if($alumno->ultimo_animo && isset($consejos[$alumno->ultimo_animo]))
                        <div class="bg-ms-claro rounded-3 p-3 mt-3 d-flex gap-3 align-items-start">
                            <span style="font-size: 1.5rem;">💡</span>
                            <div>
                                <div class="fw-medium text-ms">Te sientes {{ mb_strtolower($alumno->ultimo_animo) }} {{ $alumno->emoji_animo }}</div>
                                <div class="small">{{ $consejos[$alumno->ultimo_animo] }}</div>
                                @if(in_array($alumno->ultimo_animo, \App\Models\Alumno::ANIMOS_ALERTA))
                                    <a href="{{ route('alumno.citas.create') }}" class="btn btn-sm btn-ms mt-2">Quiero hablar con alguien</a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Accesos rápidos -->
            <div class="row g-3 mb-4">
                <div class="col-sm-4">
                    <a href="{{ route('alumno.citas') }}" class="card card-ms card-hover h-100 text-decoration-none">
                        <div class="card-body text-center">
                            <div class="icono-circulo mb-2">📅</div>
                            <div class="fw-bold text-ms">Mis citas</div>
                            <div class="small text-muted">Revisa o cancela</div>
                        </div>
                    </a>
                </div>
                <div class="col-sm-4">
                    <a href="{{ route('alumno.eventos') }}" class="card card-ms card-hover h-100 text-decoration-none">
                        <div class="card-body text-center">
                            <div class="icono-circulo mb-2">🎉</div>
                            <div class="fw-bold text-ms">Eventos</div>
                            <div class="small text-muted">Talleres y pláticas</div>
                        </div>
                    </a>
                </div>
                <div class="col-sm-4">
                    <a href="{{ route('alumno.material') }}" class="card card-ms card-hover h-100 text-decoration-none">
                        <div class="card-body text-center">
                            <div class="icono-circulo mb-2">📚</div>
                            <div class="fw-bold text-ms">Material</div>
                            <div class="small text-muted">Lecturas y ejercicios</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Próximos eventos -->
            <div class="card card-ms">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold text-ms mb-0">Próximos eventos</h2>
                        <a href="{{ route('alumno.eventos') }}" class="small text-ms">Ver todos →</a>
                    </div>
                    @forelse($eventos as $evento)
                        <div class="d-flex gap-3 align-items-center py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                            <div class="text-center bg-ms-claro rounded-3 px-3 py-2" style="min-width: 64px;">
                                <div class="fw-bold text-ms h5 mb-0">{{ $evento->fecha->format('d') }}</div>
                                <div class="small text-uppercase text-ms">{{ $evento->fecha->translatedFormat('M') }}</div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-medium">{{ $evento->titulo }}</div>
                                <div class="small text-muted">{{ $evento->hora_corta }} · {{ $evento->lugar }}</div>
                            </div>
                            <form action="{{ route('alumno.eventos.asistir', $evento) }}" method="POST">
                                @csrf
                                @if(in_array($evento->id, $asistire))
                                    <button class="btn btn-sm btn-success">✓ Asistiré</button>
                                @else
                                    <button class="btn btn-sm btn-outline-ms">Me apunto</button>
                                @endif
                            </form>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Por ahora no hay eventos programados. ¡Pronto habrá novedades!</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Columna derecha -->
        <div class="col-lg-4">
            <!-- Próxima cita -->
            <div class="card card-ms mb-4">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold text-ms mb-3">Tu próxima cita</h2>
                    @if($proximaCita)
                        <div class="d-flex gap-3 align-items-center mb-3">
                            <div class="icono-circulo">🗓️</div>
                            <div>
                                <div class="fw-bold">{{ ucfirst($proximaCita->fecha->translatedFormat('l j \\d\\e F')) }}</div>
                                <div class="text-muted small">{{ $proximaCita->hora_corta }} hrs · {{ $proximaCita->psicologoAsignado?->nombre ?? $proximaCita->psicologo }}</div>
                            </div>
                        </div>
                        <span class="badge bg-{{ $proximaCita->color_estado }} bg-opacity-10 text-{{ $proximaCita->color_estado }} px-3 py-2">
                            {{ $proximaCita->estado === 'Pendiente' ? '⏳ Esperando confirmación' : '✅ Confirmada' }}
                        </span>
                    @else
                        <p class="text-muted small">No tienes citas próximas.</p>
                        <a href="{{ route('alumno.citas.create') }}" class="btn btn-ms w-100">Agendar mi cita</a>
                    @endif
                </div>
            </div>

            <!-- Material reciente -->
            <div class="card card-ms mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h6 fw-bold text-ms mb-0">Material para ti</h2>
                        <a href="{{ route('alumno.material') }}" class="small text-ms">Ver todo →</a>
                    </div>
                    @forelse($materiales as $material)
                        <div class="d-flex gap-2 align-items-start py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                            <span style="font-size: 1.3rem;">{{ $material->emoji }}</span>
                            <div>
                                <div class="fw-medium small">{{ $material->titulo }}</div>
                                <div class="text-muted" style="font-size: .8rem;">
                                    {{ $material->tipo }}
                                    @if($material->alumno_id) · <span class="text-ms fw-medium">Solo para ti</span> @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Aún no hay material compartido.</p>
                    @endforelse
                </div>
            </div>

            <!-- Ayuda urgente -->
            <div class="card border-0 rounded-4 text-white" style="background-color: #1a1333;">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold">¿Necesitas ayuda ahora mismo?</h2>
                    <p class="small mb-2" style="color: #c4b8e8;">Si sientes que no puedes más, no estás solo. Llama gratis las 24 horas:</p>
                    <a href="tel:8009112000" class="btn btn-ms w-100">📞 Línea de la Vida 800 911 2000</a>
                </div>
            </div>
        </div>
    </div>
@endsection
