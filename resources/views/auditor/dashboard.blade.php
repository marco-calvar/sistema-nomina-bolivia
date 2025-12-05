@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">🔍 Dashboard Auditor</h1>
                <span class="badge bg-warning">Auditoría y Control</span>
            </div>
        </div>
    </div>

    <!-- Tarjetas de estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total de Nóminas</h6>
                            <h3 class="mb-0">{{ $totalNominas }}</h3>
                        </div>
                        <i class="fas fa-file-invoice-dollar fa-3x text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Nóminas Aprobadas</h6>
                            <h3 class="mb-0">{{ $nominasAprobadas }}</h3>
                        </div>
                        <i class="fas fa-check-double fa-3x text-success opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Nóminas Rechazadas</h6>
                            <h3 class="mb-0">{{ $nominasRechazadas }}</h3>
                        </div>
                        <i class="fas fa-times-circle fa-3x text-danger opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Empleados Registrados</h6>
                            <h3 class="mb-0">{{ $empleadosRegistrados }}</h3>
                        </div>
                        <i class="fas fa-users fa-3x text-info opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Secciones principales -->
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">🔐 Acciones Auditor</h5>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <a href="{{ route('auditor.nominas.index') }}" class="btn btn-outline-primary btn-block w-100 mb-2">
                                <i class="fas fa-list"></i> Ver Todas las Nóminas
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('auditor.validacion') }}" class="btn btn-outline-info btn-block w-100 mb-2">
                                <i class="fas fa-shield-alt"></i> Validación Consistencia
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('auditor.logs') }}" class="btn btn-outline-secondary btn-block w-100 mb-2">
                                <i class="fas fa-file-alt"></i> Registro Operaciones
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('auditor.comparativas') }}" class="btn btn-outline-success btn-block w-100 mb-2">
                                <i class="fas fa-chart-line"></i> Comparativas
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('auditor.reportes') }}" class="btn btn-outline-danger btn-block w-100 mb-2">
                                <i class="fas fa-chart-bar"></i> Reportes Auditoría
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('auditor.exportar') }}?periodo={{ date('Y-m') }}" class="btn btn-outline-dark btn-block w-100 mb-2">
                                <i class="fas fa-download"></i> Exportar Reporte
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">📈 Resumen Auditoría</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Nóminas Registradas</span>
                            <span class="badge bg-primary rounded-pill">{{ $totalNominas }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Autorizadas Correctamente</span>
                            <span class="badge bg-success rounded-pill">{{ $nominasAprobadas }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Con Observaciones</span>
                            <span class="badge bg-danger rounded-pill">{{ $nominasRechazadas }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Tasa Aprobación</strong>
                            <span class="badge bg-success rounded-pill">
                                @if($totalNominas > 0)
                                    {{ round(($nominasAprobadas / $totalNominas) * 100, 1) }}%
                                @else
                                    N/A
                                @endif
                            </span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">ℹ️ Información</h5>
                </div>
                <div class="card-body">
                    <p class="small mb-0">
                        <strong>Panel Auditor</strong><br>
                        Supervisa todas las operaciones del sistema. Audita nóminas, valida 
                        consistencia de datos y genera reportes de control interno.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary { border-left: 4px solid #0d6efd !important; }
.border-left-success { border-left: 4px solid #198754 !important; }
.border-left-info { border-left: 4px solid #0dcaf0 !important; }
.border-left-danger { border-left: 4px solid #dc3545 !important; }
.btn-block { display: block; }
</style>
@endsection
