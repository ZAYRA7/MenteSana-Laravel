@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
    @php
        // Si hubo error, abrimos la pestaña del formulario que lo provocó
        if ($errors->has('clave_trabajador')) { $rol = 'psicologo'; }
        elseif ($errors->has('matricula')) { $rol = 'alumno'; }
    @endphp
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="text-center mb-4">
                <div style="font-size: 2.8rem;">🧠</div>
                <h2 class="fw-bold text-ms mb-1">¡Hola de nuevo!</h2>
                <p class="text-muted">Elige cómo quieres entrar.</p>
            </div>

            <div class="card card-ms">
                <div class="card-body p-4">
                    <ul class="nav nav-pills nav-fill mb-4 bg-ms-claro rounded-pill p-1" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-pill {{ $rol === 'alumno' ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#tab-alumno" type="button">🎓 Alumno</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-pill {{ $rol === 'psicologo' ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#tab-psicologo" type="button">🩺 Psicólogo</button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <!-- Alumno -->
                        <div class="tab-pane fade {{ $rol === 'alumno' ? 'show active' : '' }}" id="tab-alumno">
                            <form action="{{ route('login.alumno') }}" method="POST">
                                @csrf
                                <label class="form-label fw-medium" for="matricula">Matrícula</label>
                                <input type="text" id="matricula" name="matricula" inputmode="numeric" autocomplete="username"
                                       class="form-control form-control-lg @error('matricula') is-invalid @enderror"
                                       value="{{ old('matricula') }}" placeholder="Ej. 2531126207" {{ $rol === 'alumno' ? 'autofocus' : '' }}>
                                @error('matricula') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text mb-3">Solo tu matrícula; tus datos se cargan solos.</div>
                                <button type="submit" class="btn btn-ms btn-lg w-100">Entrar</button>
                            </form>
                            <p class="text-center small mt-3 mb-0">
                                ¿Primera vez? <a href="{{ route('registro.alumno') }}" class="text-ms fw-medium">Regístrate aquí</a>
                            </p>
                        </div>

                        <!-- Psicólogo -->
                        <div class="tab-pane fade {{ $rol === 'psicologo' ? 'show active' : '' }}" id="tab-psicologo">
                            <form action="{{ route('login.psicologo') }}" method="POST">
                                @csrf
                                <label class="form-label fw-medium" for="clave_trabajador">Clave de trabajador</label>
                                <input type="text" id="clave_trabajador" name="clave_trabajador" autocomplete="username"
                                       class="form-control form-control-lg @error('clave_trabajador') is-invalid @enderror"
                                       value="{{ old('clave_trabajador') }}" placeholder="Ej. PSI-001" {{ $rol === 'psicologo' ? 'autofocus' : '' }}>
                                @error('clave_trabajador') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text mb-3">La clave que te asignó la universidad.</div>
                                <button type="submit" class="btn btn-ms-oscuro btn-lg w-100">Entrar</button>
                            </form>
                            <p class="text-center small mt-3 mb-0">
                                ¿Aún no tienes cuenta? <a href="{{ route('registro.psicologo') }}" class="text-ms fw-medium">Regístrate aquí</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
