@extends('layouts.app')

@section('title', 'Citas')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="fw-bold text-ms mb-0">Mis citas</h2>
            <p class="text-muted mb-0">Confirma solicitudes, reprograma o asigna nuevas citas a tus alumnos.</p>
        </div>
        <a href="{{ route('psicologo.citas.create') }}" class="btn btn-ms">+ Asignar cita</a>
    </div>

    <!-- Filtro por estado -->
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('psicologo.citas.index') }}" class="btn btn-sm btn-outline-ms {{ ! $estado ? 'active fw-bold' : '' }}">
            Todas <span class="badge bg-ms-claro text-ms">{{ $conteos->sum() }}</span>
        </a>
        @foreach(\App\Models\Cita::ESTADOS as $e)
            <a href="{{ route('psicologo.citas.index', ['estado' => $e]) }}" class="btn btn-sm btn-outline-ms {{ $estado === $e ? 'active fw-bold' : '' }}">
                {{ $e }} <span class="badge bg-ms-claro text-ms">{{ $conteos[$e] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    <div class="card card-ms">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #EEE9FF;">
                        <tr>
                            <th class="ps-4">Alumno</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Motivo</th>
                            <th>Estado</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($citas as $cita)
                            <tr>
                                <td class="ps-4">
                                    @if($cita->alumno)
                                        <a href="{{ route('psicologo.alumnos.show', $cita->alumno) }}" class="fw-medium text-decoration-none text-dark">{{ $cita->alumno->nombre }}</a>
                                        <div class="small text-muted">{{ $cita->alumno->matricula }}</div>
                                    @else
                                        <span class="fw-medium">{{ $cita->paciente }}</span>
                                    @endif
                                </td>
                                <td>{{ $cita->fecha->format('d/m/Y') }}</td>
                                <td>{{ $cita->hora_corta }}</td>
                                <td class="small text-muted" style="max-width: 220px;">{{ $cita->motivo ? \Illuminate\Support\Str::limit($cita->motivo, 50) : '—' }}</td>
                                <td>
                                    <span class="badge bg-{{ $cita->color_estado }} bg-opacity-10 text-{{ $cita->color_estado }} px-2 py-1">{{ $cita->estado }}</span>
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    @if($cita->estado === 'Pendiente')
                                        <form action="{{ route('psicologo.citas.estado', $cita) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="estado" value="Confirmada">
                                            <button class="btn btn-sm btn-success">Confirmar</button>
                                        </form>
                                    @elseif($cita->estado === 'Confirmada')
                                        <form action="{{ route('psicologo.citas.estado', $cita) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="estado" value="Atendida">
                                            <button class="btn btn-sm btn-outline-ms">✓ Atendida</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('psicologo.citas.edit', $cita) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                    <form action="{{ route('psicologo.citas.destroy', $cita) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('¿Eliminar esta cita? No se puede deshacer.')">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <div style="font-size: 2rem;">📭</div>
                                    No hay citas {{ $estado ? 'con estado "'.$estado.'"' : 'registradas aún' }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="mt-3">{{ $citas->links() }}</div>
@endsection
