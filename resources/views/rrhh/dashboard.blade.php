@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">📊 Dashboard RRHH</h1>
                <span class="badge bg-primary">Gestión de Recursos Humanos</span>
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
                            <h6 class="text-muted mb-1">Empleados Activos</h6>
                            <h3 class="mb-0">{{ $empleadosActivos }}</h3>
                        </div>
                        <i class="fas fa-users fa-3x text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Empleados Inactivos</h6>
                            <h3 class="mb-0">{{ $empleadosInactivos }}</h3>
                        </div>
                        <i class="fas fa-user-slash fa-3x text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Nóminas Procesadas</h6>
                            <h3 class="mb-0">{{ $nominasRecientes->count() }}</h3>
                        </div>
                        <i class="fas fa-file-invoice-dollar fa-3x text-info opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Acciones Rápidas</h6>
                        </div>
                        <i class="fas fa-bolt fa-3x text-success opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Secciones principales -->
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">⚙️ Acciones RRHH</h5>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <a href="{{ route('rrhh.empleados.index') }}" class="btn btn-outline-primary btn-block w-100 mb-2">
                                <i class="fas fa-list"></i> Ver Empleados
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('rrhh.empleados.crear') }}" class="btn btn-outline-success btn-block w-100 mb-2">
                                <i class="fas fa-plus"></i> Crear Empleado
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('rrhh.nomina.procesar') }}" class="btn btn-outline-info btn-block w-100 mb-2">
                                <i class="fas fa-calculator"></i> Procesar Nómina
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('rrhh.nomina.index') }}" class="btn btn-outline-secondary btn-block w-100 mb-2">
                                <i class="fas fa-history"></i> Histórico Nóminas
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">📋 Atajos Rápidos</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Empleados Activos</span>
                            <span class="badge bg-primary rounded-pill">{{ $empleadosActivos }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Pendientes Procesamiento</span>
                            <span class="badge bg-warning rounded-pill">{{ $empleadosActivos - $nominasRecientes->count() }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Nóminas Procesadas</span>
                            <span class="badge bg-success rounded-pill">{{ $nominasRecientes->count() }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">ℹ️ Información Útil</h5>
                </div>
                <div class="card-body">
                    <p class="small mb-0">
                        <strong>Panel RRHH</strong><br>
                        Desde aquí gestiona todos los aspectos de recursos humanos. Registra nuevos empleados, 
                        procesa nóminas mensuales y mantén los parámetros salariales actualizados.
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
.border-left-warning { border-left: 4px solid #ffc107 !important; }
.btn-block { display: block; }
</style>
@endsection
