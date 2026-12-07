@extends('layouts.app')

@section('title', 'Mis citas')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="fw-bold text-ms mb-0">Mis citas</h2>
            <p class="text-muted mb-0">Aquí ves el estado de cada cita que has solicitado.</p>
        </div>
        <a href="{{ route('alumno.citas.create') }}" class="btn btn-ms">+ Agendar cita</a>
    </div>

    <div class="row g-3">
        @forelse($citas as $cita)
            <div class="col-md-6 col-lg-4">
                <div class="card card-ms h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-{{ $cita->color_estado }} bg-opacity-10 text-{{ $cita->color_estado }} px-2 py-1">{{ $cita->estado }}</span>
                            <span class="small text-muted">{{ $cita->hora_corta }} hrs</span>
                        </div>
                        <h3 class="h6 fw-bold text-ms mb-1">{{ ucfirst($cita->fecha->translatedFormat('l j \\d\\e F, Y')) }}</h3>
                        <p class="small mb-2">🩺 {{ $cita->psicologoAsignado?->nombre ?? $cita->psicologo }}</p>
                        @if($cita->motivo)
                            <p class="small text-muted mb-0">“{{ \Illuminate\Support\Str::limit($cita->motivo, 90) }}”</p>
                        @endif
                    </div>
                    @if(in_array($cita->estado, ['Pendiente', 'Confirmada']))
                        <div class="card-footer bg-white border-0 text-end">
                            <form action="{{ route('alumno.citas.cancelar', $cita) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('¿Seguro que quieres cancelar esta cita?')">Cancelar cita</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card card-ms text-center p-5">
                    <div style="font-size: 3rem;">📅</div>
                    <h3 class="h5 fw-bold text-ms">Aún no tienes citas</h3>
                    <p class="text-muted">Agenda tu primera cita, solo toma un minuto.</p>
                    <div><a href="{{ route('alumno.citas.create') }}" class="btn btn-ms">Agendar ahora</a></div>
                </div>
            </div>
        @endforelse
    </div>
    <div class="mt-3">{{ $citas->links() }}</div>
@endsection
