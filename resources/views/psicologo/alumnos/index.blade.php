@extends('layouts.app')

@section('title', 'Alumnos')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="fw-bold text-ms mb-0">Alumnos</h2>
            <p class="text-muted mb-0">Expedientes de los alumnos registrados.</p>
        </div>
        <a href="{{ route('psicologo.alumnos.create') }}" class="btn btn-ms">+ Registrar alumno</a>
    </div>

    <form method="GET" action="{{ route('psicologo.alumnos.index') }}" class="mb-3">
        <div class="input-group">
            <span class="input-group-text bg-white">🔍</span>
            <input type="text" name="buscar" class="form-control" value="{{ $buscar }}" placeholder="Buscar por nombre, matrícula o carrera">
            <button class="btn btn-ms">Buscar</button>
            @if($buscar !== '')
                <a href="{{ route('psicologo.alumnos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            @endif
        </div>
    </form>

    <div class="card card-ms">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #EEE9FF;">
                        <tr>
                            <th class="ps-4">Alumno</th>
                            <th>Matrícula</th>
                            <th>Carrera</th>
                            <th>Cuatri.</th>
                            <th>Ánimo</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alumnos as $alumno)
                            <tr>
                                <td class="ps-4">
                                    <a href="{{ route('psicologo.alumnos.show', $alumno) }}" class="fw-medium text-decoration-none text-dark">{{ $alumno->nombre }}</a>
                                    <div class="small text-muted">{{ $alumno->edad ? $alumno->edad.' años' : '' }} {{ $alumno->estado_civil ? '· '.$alumno->estado_civil : '' }}</div>
                                </td>
                                <td>{{ $alumno->matricula }}</td>
                                <td>{{ $alumno->carrera }}</td>
                                <td>{{ $alumno->cuatrimestre }}°</td>
                                <td>
                                    @if($alumno->ultimo_animo)
                                        <span class="badge {{ in_array($alumno->ultimo_animo, \App\Models\Alumno::ANIMOS_ALERTA) ? 'bg-warning bg-opacity-25 text-dark' : 'bg-ms-claro text-ms' }}">
                                            {{ $alumno->emoji_animo }} {{ $alumno->ultimo_animo }}
                                        </span>
                                    @else
                                        <span class="small text-muted">Sin registrar</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    <a href="{{ route('psicologo.citas.create', ['alumno' => $alumno->id]) }}" class="btn btn-sm btn-outline-ms">Citar</a>
                                    <a href="{{ route('psicologo.alumnos.edit', $alumno) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                    <form action="{{ route('psicologo.alumnos.destroy', $alumno) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('¿Eliminar a este alumno? También se borrará su cuenta y sus citas quedarán sin alumno.')">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    {{ $buscar !== '' ? 'No encontramos alumnos con "'.$buscar.'".' : 'Aún no hay alumnos registrados.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="mt-3">{{ $alumnos->links() }}</div>
@endsection
