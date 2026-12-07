@extends('layouts.app')

@section('title', 'Editar cita')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <a href="{{ route('psicologo.citas.index') }}" class="small text-ms text-decoration-none">← Volver a citas</a>
        <div class="card card-ms mt-2">
            <div class="card-body p-4">
                <h3 class="fw-bold text-ms mb-4">Editar cita</h3>
                <form action="{{ route('psicologo.citas.update', $cita) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('citas._form', ['cita' => $cita])
                    <button type="submit" class="btn btn-ms-oscuro w-100">Actualizar cita</button>
                    <a href="{{ route('psicologo.citas.index') }}" class="btn btn-secondary w-100 mt-2">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
