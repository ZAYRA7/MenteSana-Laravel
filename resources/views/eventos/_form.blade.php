{{-- Formulario compartido de evento. Recibe $alumnos y $evento (o null). --}}
<div class="mb-3">
    <label class="form-label fw-medium" for="titulo">Título</label>
    <input type="text" id="titulo" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
           value="{{ old('titulo', $evento?->titulo) }}" placeholder="Ej. Taller de manejo del estrés">
    @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-medium" for="fecha">Fecha</label>
        <input type="date" id="fecha" name="fecha" class="form-control @error('fecha') is-invalid @enderror"
               value="{{ old('fecha', $evento?->fecha?->format('Y-m-d')) }}" @unless($evento) min="{{ today()->toDateString() }}" @endunless>
        @error('fecha') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-medium" for="hora">Hora</label>
        <input type="time" id="hora" name="hora" class="form-control @error('hora') is-invalid @enderror"
               value="{{ old('hora', $evento?->hora_corta) }}">
        @error('hora') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-medium" for="lugar">Lugar</label>
        <input type="text" id="lugar" name="lugar" class="form-control @error('lugar') is-invalid @enderror"
               value="{{ old('lugar', $evento?->lugar) }}" placeholder="Ej. Auditorio A">
        @error('lugar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-medium" for="tipo">Tipo</label>
        <input type="text" id="tipo" name="tipo" list="tipos-evento" class="form-control @error('tipo') is-invalid @enderror"
               value="{{ old('tipo', $evento?->tipo) }}" placeholder="Escribe o elige">
        <datalist id="tipos-evento">
            @foreach(\App\Models\Evento::TIPOS as $t)
                <option value="{{ $t }}">
            @endforeach
        </datalist>
        @error('tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label fw-medium" for="alumno_id">¿Para quién es?</label>
    <select id="alumno_id" name="alumno_id" class="form-select @error('alumno_id') is-invalid @enderror">
        <option value="">🌐 Todos los alumnos</option>
        @foreach($alumnos as $a)
            <option value="{{ $a->id }}" @selected((string) old('alumno_id', $evento?->alumno_id) === (string) $a->id)>⭐ Solo {{ $a->nombre }} ({{ $a->matricula }})</option>
        @endforeach
    </select>
    @error('alumno_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label fw-medium" for="descripcion">Descripción <span class="text-muted fw-normal">(opcional)</span></label>
    <textarea id="descripcion" name="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $evento?->descripcion) }}</textarea>
    @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
