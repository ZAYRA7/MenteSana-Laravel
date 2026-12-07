{{-- Campos del alumno. Se usan en el registro y en el CRUD de alumnos del psicólogo. Recibe $alumno (o null). --}}
@php
    $carreras = ['Ingeniería en Software', 'Ingeniería en Sistemas', 'Ingeniería Industrial', 'Ingeniería Mecatrónica',
                 'Administración', 'Contaduría', 'Psicología', 'Derecho', 'Enfermería', 'Mercadotecnia'];
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-medium" for="matricula">Matrícula</label>
        <input type="text" id="matricula" name="matricula" inputmode="numeric"
               class="form-control @error('matricula') is-invalid @enderror"
               value="{{ old('matricula', $alumno?->matricula) }}" placeholder="Ej. 2531126207">
        @error('matricula') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-medium" for="edad">Edad</label>
        <input type="number" id="edad" name="edad" min="15" max="99"
               class="form-control @error('edad') is-invalid @enderror"
               value="{{ old('edad', $alumno?->edad) }}" placeholder="Ej. 20">
        @error('edad') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label fw-medium" for="nombre">Nombre completo</label>
    <input type="text" id="nombre" name="nombre"
           class="form-control @error('nombre') is-invalid @enderror"
           value="{{ old('nombre', $alumno?->nombre) }}" placeholder="Nombre(s) y apellidos">
    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-medium" for="carrera">Carrera</label>
        <input type="text" id="carrera" name="carrera" list="lista-carreras"
               class="form-control @error('carrera') is-invalid @enderror"
               value="{{ old('carrera', $alumno?->carrera) }}" placeholder="Escribe o elige tu carrera">
        <datalist id="lista-carreras">
            @foreach($carreras as $c)
                <option value="{{ $c }}">
            @endforeach
        </datalist>
        @error('carrera') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3 mb-3">
        <label class="form-label fw-medium" for="cuatrimestre">Cuatrimestre</label>
        <select id="cuatrimestre" name="cuatrimestre" class="form-select @error('cuatrimestre') is-invalid @enderror">
            <option value="">Elige...</option>
            @for($i = 1; $i <= 10; $i++)
                <option value="{{ $i }}" @selected((string) old('cuatrimestre', $alumno?->cuatrimestre) === (string) $i)>{{ $i }}°</option>
            @endfor
        </select>
        @error('cuatrimestre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3 mb-3">
        <label class="form-label fw-medium" for="estado_civil">Estado civil</label>
        <select id="estado_civil" name="estado_civil" class="form-select @error('estado_civil') is-invalid @enderror">
            <option value="">Elige...</option>
            @foreach(\App\Models\Alumno::ESTADOS_CIVILES as $ec)
                <option value="{{ $ec }}" @selected(old('estado_civil', $alumno?->estado_civil) === $ec)>{{ $ec }}</option>
            @endforeach
        </select>
        @error('estado_civil') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
