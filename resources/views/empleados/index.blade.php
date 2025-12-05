@extends('layouts.app')

@section('title', 'Gestión de Empleados')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-people"></i> Empleados</h5>
        <a href="{{ route('empleados.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Nuevo Empleado
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('empleados.index') }}" method="GET" class="mb-3">
            <div class="row g-2">
                <div class="col-md-6">
                    <input type="text" name="buscar" class="form-control" placeholder="Buscar por cédula o nombre..." value="{{ request('buscar') }}">
                </div>
                <div class="col-md-3">
                    <select name="estado" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>Activo</option>
                        <option value="inactivo" {{ request('estado') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                        <option value="licencia" {{ request('estado') === 'licencia' ? 'selected' : '' }}>Licencia</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                </div>
            </div>
        </form>
        
        @if($empleados->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Cédula</th>
                        <th>Nombre</th>
                        <th>Cargo</th>
                        <th>Escalafón</th>
                        <th>Salario Base</th>
                        <th>Zona</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($empleados as $empleado)
                    <tr>
                        <td><strong>{{ $empleado->cedula }}</strong></td>
                        <td>{{ $empleado->nombre }}</td>
                        <td>{{ $empleado->cargo }}</td>
                        <td>{{ $empleado->escalafon->nombre }}</td>
                        <td>Bs. {{ number_format($empleado->salario_base, 2) }}</td>
                        <td>
                            @if($empleado->zona === 'Rural')
                                <span class="badge bg-info">Rural</span>
                            @else
                                <span class="badge bg-secondary">Urbana</span>
                            @endif
                        </td>
                        <td>
                            @if($empleado->estado === 'activo')
                                <span class="badge bg-success">Activo</span>
                            @elseif($empleado->estado === 'inactivo')
                                <span class="badge bg-danger">Inactivo</span>
                            @else
                                <span class="badge bg-warning">Licencia</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('empleados.edit', $empleado) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="{{ route('empleados.historial', $empleado) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-clock-history"></i>
                            </a>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="bi bi-gear"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <form action="{{ route('empleados.cambiar-estado', $empleado) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <input type="hidden" name="estado" value="{{ $empleado->estado === 'activo' ? 'inactivo' : 'activo' }}">
                                            <button type="submit" class="dropdown-item">
                                                {{ $empleado->estado === 'activo' ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            {{ $empleados->links() }}
        </div>
        @else
        <div class="alert alert-info text-center" role="alert">
            <i class="bi bi-info-circle"></i> No hay empleados registrados
        </div>
        @endif
    </div>
</div>
@endsection
