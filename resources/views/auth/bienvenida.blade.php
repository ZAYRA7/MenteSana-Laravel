@extends('layouts.app')

@section('title', 'Bienvenido')

@section('content')
    <div class="hero-ms p-4 p-md-5 mb-5 text-center">
        <div style="font-size: 3.5rem;">🧠</div>
        <h1 class="fw-bold display-6 mb-2">Tu bienestar también es prioridad</h1>
        <p class="lead mb-0 mx-auto" style="max-width: 640px; opacity: .9;">
            MenteSana te conecta con el área de psicología de tu universidad: agenda citas,
            únete a talleres y encuentra material para sentirte mejor.
        </p>
    </div>

    <h2 class="h5 text-center fw-bold text-ms mb-4">¿Cómo quieres entrar?</h2>

    <div class="row g-4 justify-content-center mb-5">
        <div class="col-md-5">
            <div class="card card-ms card-hover h-100 text-center p-4">
                <div class="icono-circulo mx-auto mb-3" style="width:72px;height:72px;font-size:2rem;">🎓</div>
                <h3 class="h4 fw-bold text-ms">Soy alumno</h3>
                <p class="text-muted">Agenda una cita, cuéntanos cómo te sientes y revisa los eventos y el material que tu psicólogo te comparte.</p>
                <div class="d-grid gap-2 mt-auto">
                    <a href="{{ route('login', ['rol' => 'alumno']) }}" class="btn btn-ms btn-lg">Entrar con mi matrícula</a>
                    <a href="{{ route('registro.alumno') }}" class="btn btn-outline-ms">Es mi primera vez, quiero registrarme</a>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card card-ms card-hover h-100 text-center p-4">
                <div class="icono-circulo mx-auto mb-3" style="width:72px;height:72px;font-size:2rem;">🩺</div>
                <h3 class="h4 fw-bold text-ms">Soy psicólogo</h3>
                <p class="text-muted">Organiza tu agenda, confirma citas, da seguimiento a tus alumnos y compárteles eventos y material.</p>
                <div class="d-grid gap-2 mt-auto">
                    <a href="{{ route('login', ['rol' => 'psicologo']) }}" class="btn btn-ms-oscuro btn-lg">Entrar con mi clave</a>
                    <a href="{{ route('registro.psicologo') }}" class="btn btn-outline-ms">Registrarme como psicólogo</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="icono-circulo mb-2">📅</div>
            <h4 class="h6 fw-bold text-ms">Citas en minutos</h4>
            <p class="small text-muted mb-0">Elige psicólogo, día y hora. Te avisamos cuando la confirmen.</p>
        </div>
        <div class="col-md-4">
            <div class="icono-circulo mb-2">💜</div>
            <h4 class="h6 fw-bold text-ms">Check-in de ánimo</h4>
            <p class="small text-muted mb-0">Dinos cómo te sientes y recibe un consejo al momento.</p>
        </div>
        <div class="col-md-4">
            <div class="icono-circulo mb-2">📚</div>
            <h4 class="h6 fw-bold text-ms">Material de apoyo</h4>
            <p class="small text-muted mb-0">Lecturas, videos y ejercicios elegidos para ti.</p>
        </div>
    </div>
@endsection
