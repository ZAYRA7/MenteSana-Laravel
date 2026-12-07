@extends('layouts.app')

@section('title', 'Registro de alumno')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-7">
            <div class="text-center mb-4">
                <div style="font-size: 2.8rem;">🎓</div>
                <h2 class="fw-bold text-ms mb-1">Crea tu cuenta de alumno</h2>
                <p class="text-muted">Solo te lo pedimos una vez. Después entras con tu matrícula.</p>
            </div>

            <div class="card card-ms">
                <div class="card-body p-4">
                    <form action="{{ route('registro.alumno.store') }}" method="POST">
                        @csrf
                        @include('partials.campos-alumno', ['alumno' => null])

                        <button type="submit" class="btn btn-ms btn-lg w-100 mt-2">Crear mi cuenta</button>
                    </form>
                    <p class="text-center small mt-3 mb-0">
                        ¿Ya tienes cuenta? <a href="{{ route('login', ['rol' => 'alumno']) }}" class="text-ms fw-medium">Inicia sesión</a>
                    </p>
                </div>
            </div>
            <p class="text-center small text-muted mt-3">🔒 Tus datos solo los ve el área de psicología.</p>
        </div>
    </div>
@endsection
