@extends('layouts.app')

@section('title', 'Material de apoyo')

@section('content')
    <div class="mb-3">
        <h2 class="fw-bold text-ms mb-0">Material de apoyo</h2>
        <p class="text-muted mb-0">Recursos que el área de psicología comparte contigo.</p>
    </div>

    <!-- Filtros -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('alumno.material') }}" class="btn btn-sm btn-outline-ms {{ ! $tipo ? 'active fw-bold' : '' }}">Todo</a>
        @foreach(\App\Models\Material::TIPOS as $t => $emoji)
            <a href="{{ route('alumno.material', ['tipo' => $t]) }}" class="btn btn-sm btn-outline-ms {{ $tipo === $t ? 'active fw-bold' : '' }}">{{ $emoji }} {{ $t }}</a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse($materiales as $material)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card card-ms h-100">
                    <div class="card-body">
                        <div class="d-flex gap-3 align-items-center mb-2">
                            <div class="icono-circulo">{{ $material->emoji }}</div>
                            <div>
                                <span class="small text-muted">{{ $material->tipo }}</span>
                                @if($material->alumno_id)
                                    <span class="badge bg-warning bg-opacity-25 text-dark ms-1">⭐ Para ti</span>
                                @endif
                                <h5 class="fw-bold text-ms mb-0">{{ $material->titulo }}</h5>
                            </div>
                        </div>
                        @if($material->descripcion)
                            <p class="small mb-0">{{ $material->descripcion }}</p>
                        @endif
                    </div>
                    <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
                        <span class="small text-muted">{{ $material->psicologo?->nombre ?? 'Área de psicología' }}</span>
                        @if($material->enlace)
                            <a href="{{ $material->enlace }}" target="_blank" rel="noopener" class="btn btn-sm btn-ms">Abrir ↗</a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card card-ms text-center p-5">
                    <div style="font-size: 3rem;">📚</div>
                    <h3 class="h5 fw-bold text-ms">Aún no hay material {{ $tipo ? 'de este tipo' : '' }}</h3>
                    <p class="text-muted mb-0">Tu psicólogo puede compartirte lecturas, videos y ejercicios.</p>
                </div>
            </div>
        @endforelse
    </div>
    <div class="mt-3">{{ $materiales->links() }}</div>
@endsection
