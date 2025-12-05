@extends('layouts.app')

@section('title', 'Auditor - Control y Reportes')

@section('content')
<div class="container-fluid">
    
    <!-- KPIs de Auditoría -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title">Total de Nóminas</h6>
                    <h3 class="mb-0">{{ $totalNominas }}</h3>
                    <small>Procesadas en el sistema</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">Nóminas Completas</h6>
                    <h3 class="mb-0">{{ $nominasCompletas }}</h3>
                    <small>Procesadas exitosamente</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6 class="card-title">Con Errores</h6>
                    <h3 class="mb-0">{{ $nominasConErrores }}</h3>
                    <small>Requieren investigación</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title">Total Empleados</h6>
                    <h3 class="mb-0">{{ $totalEmpleados }}</h3>
                    <small>En el sistema</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Nóminas Recientes para Auditoría -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-clipboard-check"></i> Nóminas para Auditoría</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Período</th>
                                    <th>Estado</th>
                                    <th>Empleados</th>
                                    <th>Monto Total</th>
                                    <th>Procesada por</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($nominasRecientes as $nomina)
                                <tr>
                                    <td><strong>{{ $nomina->periodo }}</strong></td>
                                    <td>
                                        <span class="badge {{ 
                                            $nomina->estado === 'completado' ? 'bg-success' : 
                                            ($nomina->estado === 'procesada' ? 'bg-info' : 
                                            ($nomina->estado === 'error' ? 'bg-danger' : 'bg-warning')) 
                                        }}">
                                            {{ ucfirst($nomina->estado) }}
                                        </span>
                                    </td>
                                    <td>{{ $nomina->empleados_procesados }}</td>
                                    <td>Bs. {{ number_format($nomina->monto_total, 2, ',', '.') }}</td>
                                    <td>{{ $nomina->usuario->name ?? 'Sistema' }}</td>
                                    <td>{{ $nomina->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('nomina.show', $nomina) }}" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i> Auditar
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No hay nóminas para auditar</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reportes de Control -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Reportes Disponibles</h5>
                </div>
                <div class="card-body">
                    <a href="#" class="btn btn-outline-primary btn-block mb-2 w-100">
                        <i class="bi bi-file-earmark-pdf"></i> Reporte de Nóminas por Período
                    </a>
                    <a href="#" class="btn btn-outline-primary btn-block mb-2 w-100">
                        <i class="bi bi-file-earmark-pdf"></i> Reporte de Discrepancias
                    </a>
                    <a href="#" class="btn btn-outline-primary btn-block mb-2 w-100">
                        <i class="bi bi-file-earmark-pdf"></i> Reporte de Auditoría
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Log de Auditoría</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted"><small>Últimas operaciones registradas</small></p>
                    <a href="#" class="btn btn-outline-secondary btn-block w-100">
                        <i class="bi bi-eye"></i> Ver Log Completo
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
