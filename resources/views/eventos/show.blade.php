@extends('layouts.app')

@section('title', $evento->titulo)

@section('content')
    <a href="{{ route('psicologo.eventos.index') }}" class="small text-ms text-decoration-none">← Volver a eventos</a>

    <div class="row g-4 mt-1">
        <div class="col-lg-7">
            <div class="card card-ms h-100">
                <div class="card-body p-4">
                    <span class="badge bg-ms-claro text-ms px-2 py-1 mb-2">{{ $evento->tipo }}</span>
                    <h2 class="fw-bold text-ms">{{ $evento->titulo }}</h2>
                    <p class="mb-1">🗓️ {{ ucfirst($evento->fecha->translatedFormat('l j \\d\\e F, Y')) }} · {{ $evento->hora_corta }} hrs</p>
                    <p class="mb-1">📍 {{ $evento->lugar }}</p>
                    <p class="mb-3">
                        @if($evento->alumno) ⭐ Solo para {{ $evento->alumno->nombre }} @else 🌐 Para todos los alumnos @endif
                    </p>
                    @if($evento->descripcion)
                        <p class="mb-0">{{ $evento->descripcion }}</p>
                    @endif
                </div>
                @if($evento->psicologo_id === null || $evento->psicologo_id === $usuario->id)
                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <a href="{{ route('psicologo.eventos.edit', $evento) }}" class="btn btn-outline-primary">Editar</a>
                    </div>
                @endif
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card card-ms h-100">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold text-ms">👥 Asistentes ({{ $evento->asistentes->count() }})</h3>
                    @forelse($evento->asistentes as $alumno)
                        <div class="d-flex justify-content-between py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                            <a href="{{ route('psicologo.alumnos.show', $alumno) }}" class="text-decoration-none text-dark">{{ $alumno->nombre }}</a>
                            <span class="small text-muted">{{ $alumno->matricula }}</span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Todavía nadie se ha apuntado.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
