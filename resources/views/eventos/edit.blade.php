@extends('layouts.app')

@section('title', 'Editar evento')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="{{ route('psicologo.eventos.index') }}" class="small text-ms text-decoration-none">← Volver a eventos</a>
            <div class="card card-ms mt-2">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-ms mb-4">Editar evento</h3>
                    <form action="{{ route('psicologo.eventos.update', $evento) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('eventos._form', ['evento' => $evento])
                        <button type="submit" class="btn btn-ms-oscuro w-100">Actualizar evento</button>
                        <a href="{{ route('psicologo.eventos.index') }}" class="btn btn-secondary w-100 mt-2">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
