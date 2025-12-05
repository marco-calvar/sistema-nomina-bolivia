@extends('layouts.app')

@section('title', 'RRHH - Gestión de Personal y Nómina')

@section('content')
<div class="container-fluid">
    
    <!-- KPIs del RRHH -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title">Empleados Activos</h6>
                    <h3 class="mb-0">{{ $totalEmpleados }}</h3>
                    <small>Personal vigente</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-title">Empleados Inactivos</h6>
                    <h3 class="mb-0">{{ $empleadosInactivos }}</h3>
                    <small>Retirados o licencia</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title">Nóminas Pendientes</h6>
                    <h3 class="mb-0">{{ $nominasPendientes }}</h3>
                    <small>Por procesar</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">Última Nómina</h6>
                    <h3 class="mb-0">{{ $ultimaNomina ? $ultimaNomina->periodo : 'N/A' }}</h3>
                    <small>{{ $ultimaNomina ? $ultimaNomina->estado : '-' }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones Rápidas -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-lightning"></i> Acciones Rápidas</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('empleados.create') }}" class="btn btn-success me-2">
                        <i class="bi bi-plus-circle"></i> Agregar Empleado
                    </a>
                    <a href="{{ route('empleados.index') }}" class="btn btn-info me-2">
                        <i class="bi bi-people"></i> Gestionar Empleados
                    </a>
                    <a href="{{ route('nomina.create') }}" class="btn btn-primary me-2">
                        <i class="bi bi-calculator"></i> Procesar Nómina
                    </a>
                    <a href="{{ route('nomina.index') }}" class="btn btn-secondary">
                        <i class="bi bi-file-earmark-text"></i> Ver Nóminas
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Nóminas Recientes -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Nóminas Recientes</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Período</th>
                                    <th>Estado</th>
                                    <th>Empleados</th>
                                    <th>Monto Total</th>
                                    <th>Procesada</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($nominasRecientes as $nomina)
                                <tr>
                                    <td><strong>{{ $nomina->periodo }}</strong></td>
                                    <td>
                                        <span class="badge {{ $nomina->estado === 'completado' ? 'bg-success' : ($nomina->estado === 'procesada' ? 'bg-info' : 'bg-warning') }}">
                                            {{ ucfirst($nomina->estado) }}
                                        </span>
                                    </td>
                                    <td>{{ $nomina->empleados_procesados }}</td>
                                    <td>Bs. {{ number_format($nomina->monto_total, 2, ',', '.') }}</td>
                                    <td>{{ $nomina->fecha_procesamiento ? date('d/m/Y', strtotime($nomina->fecha_procesamiento)) : '-' }}</td>
                                    <td>
                                        <a href="{{ route('nomina.show', $nomina) }}" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i> Ver
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No hay nóminas registradas</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
