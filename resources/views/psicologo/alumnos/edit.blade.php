@extends('layouts.app')

@section('title', 'Editar alumno')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-8">
            <a href="{{ route('psicologo.alumnos.index') }}" class="small text-ms text-decoration-none">← Volver a alumnos</a>
            <div class="card card-ms mt-2">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-ms mb-4">Editar alumno</h3>
                    <form action="{{ route('psicologo.alumnos.update', $alumno) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('partials.campos-alumno', ['alumno' => $alumno])

                        <div class="mb-3">
                            <label class="form-label fw-medium" for="ultimo_animo">Último ánimo</label>
                            <select id="ultimo_animo" name="ultimo_animo" class="form-select @error('ultimo_animo') is-invalid @enderror">
                                <option value="">Sin registrar</option>
                                @foreach(\App\Models\Alumno::ANIMOS as $animo => $emoji)
                                    <option value="{{ $animo }}" @selected(old('ultimo_animo', $alumno->ultimo_animo) === $animo)>{{ $emoji }} {{ $animo }}</option>
                                @endforeach
                            </select>
                            @error('ultimo_animo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-ms-oscuro w-100">Actualizar alumno</button>
                        <a href="{{ route('psicologo.alumnos.index') }}" class="btn btn-secondary w-100 mt-2">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
