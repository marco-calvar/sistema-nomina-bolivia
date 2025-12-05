@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="dashboard-card">
            <i class="bi bi-people" style="font-size: 32px; color: var(--primary-color);"></i>
            <h3>{{ $totalEmpleados ?? 0 }}</h3>
            <p>Empleados Activos</p>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="dashboard-card">
            <i class="bi bi-file-text" style="font-size: 32px; color: var(--secondary-color);"></i>
            <h3>{{ $ultimaNomina ? date('m/Y', strtotime($ultimaNomina->periodo . '-01')) : 'N/A' }}</h3>
            <p>Última Nómina</p>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="dashboard-card">
            <i class="bi bi-cash-coin" style="font-size: 32px; color: #10b981;"></i>
            <h3>{{ number_format($ultimaNomina->monto_total ?? 0, 2) }}</h3>
            <p>Monto Total</p>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="dashboard-card">
            <i class="bi bi-check-circle" style="font-size: 32px; color: #f59e0b;"></i>
            <h3>{{ $ultimaNomina->empleados_procesados ?? 0 }}</h3>
            <p>Empleados Procesados</p>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Nóminas Recientes</h5>
            </div>
            <div class="card-body">
                @if($nominasRecientes && $nominasRecientes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Período</th>
                                <th>Procesada</th>
                                <th>Empleados</th>
                                <th>Monto Total</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($nominasRecientes as $nomina)
                            <tr>
                                <td><strong>{{ $nomina->periodo }}</strong></td>
                                <td>{{ $nomina->fecha_procesamiento ? date('d/m/Y H:i', strtotime($nomina->fecha_procesamiento)) : 'Pendiente' }}</td>
                                <td>{{ $nomina->empleados_procesados }}</td>
                                <td><strong>Bs. {{ number_format($nomina->monto_total, 2) }}</strong></td>
                                <td>
                                    @if($nomina->estado === 'completado')
                                        <span class="badge bg-success">Completado</span>
                                    @elseif($nomina->estado === 'error')
                                        <span class="badge bg-danger">Error</span>
                                    @else
                                        <span class="badge bg-warning">{{ ucfirst($nomina->estado) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('nomina.show', $nomina) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted text-center">No hay nóminas procesadas</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightning-fill"></i> Acciones Rápidas</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('nomina.create') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-plus-circle"></i> Procesar Nómina
                    </a>
                    <a href="{{ route('empleados.create') }}" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-person-plus"></i> Nuevo Empleado
                    </a>
                    <a href="{{ route('empleados.index') }}" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-list"></i> Ver Empleados
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Información</h5>
            </div>
            <div class="card-body">
                <p><strong>Sistema:</strong> Nóminas Magisterio</p>
                <p><strong>Versión:</strong> 1.0.0</p>
                <p><strong>Fecha:</strong> {{ now()->format('d/m/Y') }}</p>
                <p class="text-muted text-sm mb-0">Sistema de gestión de nóminas para el Magisterio de Educación en Bolivia</p>
            </div>
        </div>
    </div>
</div>
@endsection
