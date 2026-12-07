{{-- Formulario compartido de cita (psicólogo). Recibe $alumnos, $cita (o null) y opcionalmente $alumnoSeleccionado. --}}
<div class="mb-3">
    <label class="form-label fw-medium" for="alumno_id">Alumno</label>
    <select id="alumno_id" name="alumno_id" class="form-select @error('alumno_id') is-invalid @enderror">
        <option value="">Elige al alumno...</option>
        @foreach($alumnos as $a)
            <option value="{{ $a->id }}" @selected((string) old('alumno_id', $cita?->alumno_id ?? ($alumnoSeleccionado ?? '')) === (string) $a->id)>
                {{ $a->nombre }} — {{ $a->matricula }}
            </option>
        @endforeach
    </select>
    @error('alumno_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if($alumnos->isEmpty())
        <div class="form-text text-danger">No hay alumnos registrados. <a href="{{ route('psicologo.alumnos.create') }}">Registra uno</a>.</div>
    @endif
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-medium" for="fecha">Fecha</label>
        <input type="date" id="fecha" name="fecha" class="form-control @error('fecha') is-invalid @enderror"
               value="{{ old('fecha', $cita?->fecha?->format('Y-m-d')) }}" @unless($cita) min="{{ today()->toDateString() }}" @endunless>
        @error('fecha') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-medium" for="hora">Hora</label>
        <input type="time" id="hora" name="hora" class="form-control @error('hora') is-invalid @enderror"
               value="{{ old('hora', $cita?->hora_corta) }}">
        @error('hora') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label fw-medium" for="estado">Estado</label>
    <select id="estado" name="estado" class="form-select @error('estado') is-invalid @enderror">
        @foreach(\App\Models\Cita::ESTADOS as $e)
            <option value="{{ $e }}" @selected(old('estado', $cita?->estado ?? 'Confirmada') === $e)>{{ $e }}</option>
        @endforeach
    </select>
    @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label fw-medium" for="motivo">Motivo / notas <span class="text-muted fw-normal">(opcional)</span></label>
    <textarea id="motivo" name="motivo" rows="3" class="form-control @error('motivo') is-invalid @enderror">{{ old('motivo', $cita?->motivo) }}</textarea>
    @error('motivo') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
