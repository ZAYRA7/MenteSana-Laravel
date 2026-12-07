@extends('layouts.app')

@section('title', 'Editar material')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="{{ route('psicologo.material.index') }}" class="small text-ms text-decoration-none">← Volver a material</a>
            <div class="card card-ms mt-2">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-ms mb-4">Editar material</h3>
                    <form action="{{ route('psicologo.material.update', $material) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('material._form', ['material' => $material])
                        <button type="submit" class="btn btn-ms-oscuro w-100">Actualizar</button>
                        <a href="{{ route('psicologo.material.index') }}" class="btn btn-secondary w-100 mt-2">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
