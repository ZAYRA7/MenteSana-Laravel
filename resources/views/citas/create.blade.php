@extends('layouts.app')

@section('title', 'Asignar cita')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <a href="{{ route('psicologo.citas.index') }}" class="small text-ms text-decoration-none">← Volver a citas</a>
        <div class="card card-ms mt-2">
            <div class="card-body p-4">
                <h3 class="fw-bold text-ms mb-4">Asignar cita a un alumno</h3>
                <form action="{{ route('psicologo.citas.store') }}" method="POST">
                    @csrf
                    @include('citas._form', ['cita' => null])
                    <button type="submit" class="btn btn-ms w-100">Guardar cita</button>
                    <a href="{{ route('psicologo.citas.index') }}" class="btn btn-secondary w-100 mt-2">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
