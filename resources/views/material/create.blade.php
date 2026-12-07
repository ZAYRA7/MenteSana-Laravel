@extends('layouts.app')

@section('title', 'Compartir material')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="{{ route('psicologo.material.index') }}" class="small text-ms text-decoration-none">← Volver a material</a>
            <div class="card card-ms mt-2">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-ms mb-4">Compartir material</h3>
                    <form action="{{ route('psicologo.material.store') }}" method="POST">
                        @csrf
                        @include('material._form', ['material' => null])
                        <button type="submit" class="btn btn-ms w-100">Compartir</button>
                        <a href="{{ route('psicologo.material.index') }}" class="btn btn-secondary w-100 mt-2">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
