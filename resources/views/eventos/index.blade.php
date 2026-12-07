@extends('layouts.app')

@section('title', 'Eventos')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="fw-bold text-ms mb-0">Eventos</h2>
            <p class="text-muted mb-0">Publica talleres y pláticas para todos o invita a un alumno en particular.</p>
        </div>
        <a href="{{ route('psicologo.eventos.create') }}" class="btn btn-ms">+ Nuevo evento</a>
    </div>

    <div class="d-flex gap-2 mb-4">
        <a href="{{ route('psicologo.eventos.index') }}" class="btn btn-sm btn-outline-ms {{ ! $verPasados ? 'active fw-bold' : '' }}">Próximos</a>
        <a href="{{ route('psicologo.eventos.index', ['pasados' => 1]) }}" class="btn btn-sm btn-outline-ms {{ $verPasados ? 'active fw-bold' : '' }}">Pasados</a>
    </div>

    <div class="row g-4">
        @forelse($eventos as $evento)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card card-ms h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-ms-claro text-ms px-2 py-1">{{ $evento->tipo }}</span>
                            <span class="small text-muted">👥 {{ $evento->asistentes_count }}</span>
                        </div>
                        <h5 class="fw-bold text-ms">{{ $evento->titulo }}</h5>
                        <p class="text-muted mb-1">🗓️ {{ $evento->fecha->format('d/m/Y') }} · {{ $evento->hora_corta }} hrs</p>
                        <p class="fw-medium mb-2">📍 {{ $evento->lugar }}</p>
                        <p class="small mb-2">
                            @if($evento->alumno)
                                ⭐ Solo para <strong>{{ $evento->alumno->nombre }}</strong>
                            @else
                                🌐 Para todos los alumnos
                            @endif
                        </p>
                        @if($evento->descripcion)
                            <p class="mb-0 small text-muted">{{ \Illuminate\Support\Str::limit($evento->descripcion, 120) }}</p>
                        @endif
                    </div>
                    <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
                        <span class="small text-muted">{{ $evento->psicologo?->nombre ?? '' }}</span>
                        <div class="text-nowrap">
                            <a href="{{ route('psicologo.eventos.show', $evento) }}" class="btn btn-sm btn-outline-ms">Ver</a>
                            @if($evento->psicologo_id === null || $evento->psicologo_id === $usuario->id)
                                <a href="{{ route('psicologo.eventos.edit', $evento) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form action="{{ route('psicologo.eventos.destroy', $evento) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('¿Eliminar evento?')">Eliminar</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card card-ms text-center p-5">
                    <div style="font-size: 3rem;">🎉</div>
                    <h3 class="h5 fw-bold text-ms">No hay eventos {{ $verPasados ? 'pasados' : 'próximos' }}</h3>
                    @unless($verPasados)
                        <div><a href="{{ route('psicologo.eventos.create') }}" class="btn btn-ms mt-2">Crear el primero</a></div>
                    @endunless
                </div>
            </div>
        @endforelse
    </div>
    <div class="mt-3">{{ $eventos->links() }}</div>
@endsection
