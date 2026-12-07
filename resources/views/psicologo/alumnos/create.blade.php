@extends('layouts.app')

@section('title', 'Registrar alumno')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-8">
            <a href="{{ route('psicologo.alumnos.index') }}" class="small text-ms text-decoration-none">← Volver a alumnos</a>
            <div class="card card-ms mt-2">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-ms mb-1">Registrar alumno</h3>
                    <p class="text-muted mb-4">El alumno podrá entrar después con su matrícula.</p>
                    <form action="{{ route('psicologo.alumnos.store') }}" method="POST">
                        @csrf
                        @include('partials.campos-alumno', ['alumno' => null])
                        <button type="submit" class="btn btn-ms w-100 mt-2">Guardar alumno</button>
                        <a href="{{ route('psicologo.alumnos.index') }}" class="btn btn-secondary w-100 mt-2">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
