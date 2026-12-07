@extends('layouts.app')

@section('title', 'Registro de psicólogo')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="text-center mb-4">
                <div style="font-size: 2.8rem;">🩺</div>
                <h2 class="fw-bold text-ms mb-1">Registro de psicólogo</h2>
                <p class="text-muted">Después entras solo con tu clave de trabajador.</p>
            </div>

            <div class="card card-ms">
                <div class="card-body p-4">
                    <form action="{{ route('registro.psicologo.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-medium" for="nombre">Nombre completo</label>
                            <input type="text" id="nombre" name="nombre"
                                   class="form-control @error('nombre') is-invalid @enderror"
                                   value="{{ old('nombre') }}" placeholder="Ej. María Gómez Herrera">
                            @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium" for="clave_trabajador">Clave de trabajador</label>
                            <input type="text" id="clave_trabajador" name="clave_trabajador"
                                   class="form-control @error('clave_trabajador') is-invalid @enderror"
                                   value="{{ old('clave_trabajador') }}" placeholder="Ej. PSI-001">
                            @error('clave_trabajador') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <button type="submit" class="btn btn-ms-oscuro btn-lg w-100">Crear mi cuenta</button>
                    </form>
                    <p class="text-center small mt-3 mb-0">
                        ¿Ya tienes cuenta? <a href="{{ route('login', ['rol' => 'psicologo']) }}" class="text-ms fw-medium">Inicia sesión</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
