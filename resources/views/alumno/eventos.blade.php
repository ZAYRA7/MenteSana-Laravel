@extends('layouts.app')

@section('title', 'Eventos')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold text-ms mb-0">Eventos</h2>
        <p class="text-muted mb-0">Talleres, pláticas y actividades del área de psicología. Apúntate a los que te interesen.</p>
    </div>

    <div class="row g-4">
        @forelse($eventos as $evento)
            @php($voy = in_array($evento->id, $asistire))
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card card-ms h-100 {{ $voy ? 'border border-success' : '' }}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-ms-claro text-ms px-2 py-1">{{ $evento->tipo }}</span>
                            @if($evento->alumno_id)
                                <span class="badge bg-warning bg-opacity-25 text-dark">⭐ Invitación personal</span>
                            @endif
                        </div>
                        <h5 class="fw-bold text-ms">{{ $evento->titulo }}</h5>
                        <p class="text-muted mb-1">🗓️ {{ ucfirst($evento->fecha->translatedFormat('l j \\d\\e F')) }} · {{ $evento->hora_corta }} hrs</p>
                        <p class="fw-medium mb-2">📍 {{ $evento->lugar }}</p>
                        @if($evento->descripcion)
                            <p class="mb-0 small">{{ $evento->descripcion }}</p>
                        @endif
                    </div>
                    <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
                        <span class="small text-muted">👥 {{ $evento->asistentes_count }} {{ $evento->asistentes_count == 1 ? 'asistente' : 'asistentes' }}</span>
                        <form action="{{ route('alumno.eventos.asistir', $evento) }}" method="POST">
                            @csrf
                            @if($voy)
                                <button class="btn btn-sm btn-success" title="Toca para quitarte">✓ Asistiré</button>
                            @else
                                <button class="btn btn-sm btn-ms">Me apunto</button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card card-ms text-center p-5">
                    <div style="font-size: 3rem;">🎉</div>
                    <h3 class="h5 fw-bold text-ms">No hay eventos próximos</h3>
                    <p class="text-muted mb-0">Cuando el área de psicología publique uno, aparecerá aquí.</p>
                </div>
            </div>
        @endforelse
    </div>
    <div class="mt-3">{{ $eventos->links() }}</div>
@endsection
