@extends('layouts.app')

@section('title', 'Material')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="fw-bold text-ms mb-0">Material de apoyo</h2>
            <p class="text-muted mb-0">Comparte lecturas, videos, audios y ejercicios con todos o con un alumno.</p>
        </div>
        <a href="{{ route('psicologo.material.create') }}" class="btn btn-ms">+ Compartir material</a>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('psicologo.material.index') }}" class="btn btn-sm btn-outline-ms {{ ! $tipo ? 'active fw-bold' : '' }}">Todo</a>
        @foreach(\App\Models\Material::TIPOS as $t => $emoji)
            <a href="{{ route('psicologo.material.index', ['tipo' => $t]) }}" class="btn btn-sm btn-outline-ms {{ $tipo === $t ? 'active fw-bold' : '' }}">{{ $emoji }} {{ $t }}</a>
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
                                <h5 class="fw-bold text-ms mb-0">{{ $material->titulo }}</h5>
                            </div>
                        </div>
                        <p class="small mb-2">
                            @if($material->alumno) ⭐ Para <strong>{{ $material->alumno->nombre }}</strong> @else 🌐 Para todos @endif
                        </p>
                        @if($material->descripcion)
                            <p class="small text-muted mb-0">{{ \Illuminate\Support\Str::limit($material->descripcion, 120) }}</p>
                        @endif
                    </div>
                    <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
                        @if($material->enlace)
                            <a href="{{ $material->enlace }}" target="_blank" rel="noopener" class="small text-ms">Abrir enlace ↗</a>
                        @else
                            <span class="small text-muted">{{ $material->psicologo?->nombre }}</span>
                        @endif
                        @if($material->psicologo_id === null || $material->psicologo_id === $usuario->id)
                            <div class="text-nowrap">
                                <a href="{{ route('psicologo.material.edit', $material) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form action="{{ route('psicologo.material.destroy', $material) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('¿Eliminar este material?')">Eliminar</button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card card-ms text-center p-5">
                    <div style="font-size: 3rem;">📚</div>
                    <h3 class="h5 fw-bold text-ms">Aún no hay material {{ $tipo ? 'de este tipo' : '' }}</h3>
                    <div><a href="{{ route('psicologo.material.create') }}" class="btn btn-ms mt-2">Compartir el primero</a></div>
                </div>
            </div>
        @endforelse
    </div>
    <div class="mt-3">{{ $materiales->links() }}</div>
@endsection
