{{-- Formulario compartido de material. Recibe $alumnos, $material (o null) y opcionalmente $alumnoSeleccionado. --}}
<div class="mb-3">
    <label class="form-label fw-medium" for="titulo">Título</label>
    <input type="text" id="titulo" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
           value="{{ old('titulo', $material?->titulo) }}" placeholder="Ej. Respiración 4-7-8 para la ansiedad">
    @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<label class="form-label fw-medium">Tipo</label>
<div class="row g-2 mb-1">
    @foreach(\App\Models\Material::TIPOS as $t => $emoji)
        <div class="col-6 col-md-3">
            <input type="radio" class="btn-check" name="tipo" id="tipo-{{ $loop->index }}" value="{{ $t }}"
                   @checked(old('tipo', $material?->tipo ?? 'Lectura') === $t)>
            <label class="btn btn-outline-ms w-100" for="tipo-{{ $loop->index }}">{{ $emoji }} {{ $t }}</label>
        </div>
    @endforeach
</div>
@error('tipo') <div class="text-danger small">{{ $message }}</div> @enderror

<div class="mb-3 mt-3">
    <label class="form-label fw-medium" for="enlace">Enlace <span class="text-muted fw-normal">(opcional: video, PDF, página...)</span></label>
    <input type="url" id="enlace" name="enlace" class="form-control @error('enlace') is-invalid @enderror"
           value="{{ old('enlace', $material?->enlace) }}" placeholder="https://...">
    @error('enlace') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-medium" for="alumno_id">¿Para quién es?</label>
    <select id="alumno_id" name="alumno_id" class="form-select @error('alumno_id') is-invalid @enderror">
        <option value="">🌐 Todos los alumnos</option>
        @foreach($alumnos as $a)
            <option value="{{ $a->id }}" @selected((string) old('alumno_id', $material?->alumno_id ?? ($alumnoSeleccionado ?? '')) === (string) $a->id)>⭐ Solo {{ $a->nombre }} ({{ $a->matricula }})</option>
        @endforeach
    </select>
    @error('alumno_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-medium" for="descripcion">Descripción o instrucciones</label>
    <textarea id="descripcion" name="descripcion" rows="4" class="form-control @error('descripcion') is-invalid @enderror"
              placeholder="Explica de qué trata o cómo hacer el ejercicio">{{ old('descripcion', $material?->descripcion) }}</textarea>
    @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
