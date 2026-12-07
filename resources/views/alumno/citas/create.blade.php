@extends('layouts.app')

@section('title', 'Agendar cita')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <a href="{{ route('alumno.citas') }}" class="small text-ms text-decoration-none">← Volver a mis citas</a>
            <div class="card card-ms mt-2">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-ms mb-1">Agendar una cita</h3>
                    <p class="text-muted mb-4">Elige con quién, cuándo y cuéntanos brevemente el motivo (es opcional).</p>

                    @if($psicologos->isEmpty())
                        <div class="alert alert-warning mb-0">Todavía no hay psicólogos registrados. Intenta más tarde.</div>
                    @else
                        <form action="{{ route('alumno.citas.store') }}" method="POST">
                            @csrf
                            <label class="form-label fw-medium">Psicólogo</label>
                            <div class="row g-2 mb-1">
                                @foreach($psicologos as $psicologo)
                                    <div class="col-sm-6">
                                        <input type="radio" class="btn-check" name="psicologo_id" id="psi-{{ $psicologo->id }}"
                                               value="{{ $psicologo->id }}" @checked((string) old('psicologo_id', $psicologos->count() === 1 ? $psicologo->id : '') === (string) $psicologo->id)>
                                        <label class="btn btn-outline-ms w-100 text-start py-2" for="psi-{{ $psicologo->id }}">🩺 {{ $psicologo->nombre }}</label>
                                    </div>
                                @endforeach
                            </div>
                            @error('psicologo_id') <div class="text-danger small">{{ $message }}</div> @enderror

                            <div class="row mt-3">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium" for="fecha">Fecha</label>
                                    <input type="date" id="fecha" name="fecha" min="{{ today()->toDateString() }}"
                                           class="form-control @error('fecha') is-invalid @enderror" value="{{ old('fecha') }}">
                                    @error('fecha') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium" for="hora">Hora</label>
                                    <input type="time" id="hora" name="hora" min="08:00" max="19:00" step="1800"
                                           class="form-control @error('hora') is-invalid @enderror" value="{{ old('hora') }}">
                                    @error('hora') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">Horario de atención: 8:00 a 19:00.</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium" for="motivo">¿Qué te gustaría platicar? <span class="text-muted fw-normal">(opcional)</span></label>
                                <textarea id="motivo" name="motivo" rows="3" class="form-control @error('motivo') is-invalid @enderror"
                                          placeholder="Ej. Me he sentido muy estresado con la escuela...">{{ old('motivo') }}</textarea>
                                @error('motivo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <button type="submit" class="btn btn-ms btn-lg w-100">Solicitar cita</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
