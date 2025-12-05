@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">⚙️ Dashboard Administrador</h1>
                <span class="badge bg-dark">Control del Sistema</span>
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
                            <h6 class="text-muted mb-1">Total de Usuarios</h6>
                            <h3 class="mb-0">{{ $totalUsuarios }}</h3>
                        </div>
                        <i class="fas fa-user-tie fa-3x text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Empleados Registrados</h6>
                            <h3 class="mb-0">{{ $totalEmpleados }}</h3>
                        </div>
                        <i class="fas fa-users fa-3x text-success opacity-50"></i>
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
                            <h3 class="mb-0">{{ $totalNominas }}</h3>
                        </div>
                        <i class="fas fa-file-invoice-dollar fa-3x text-info opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Monto Total Pagado</h6>
                            <h3 class="mb-0">Bs. {{ number_format($montoTotalPagado, 0) }}</h3>
                        </div>
                        <i class="fas fa-money-bill-wave fa-3x text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos y estadísticas adicionales -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">👥 Usuarios por Rol</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @forelse($usuariosPorRol as $rol => $cantidad)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $rol }}</span>
                                <span class="badge bg-primary rounded-pill">{{ $cantidad }}</span>
                            </div>
                        @empty
                            <p class="text-muted">Sin datos</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">📊 Actividad Reciente</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Nóminas últimos 30 días</span>
                            <span class="badge bg-success rounded-pill">{{ $nominasUltimos30Dias }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Empleados Activos</span>
                            <span class="badge bg-info rounded-pill">{{ $totalEmpleados }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Total de Usuarios</span>
                            <span class="badge bg-warning rounded-pill">{{ $totalUsuarios }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones principales -->
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">⚙️ Acciones Administrador</h5>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-primary btn-block w-100 mb-2">
                                <i class="fas fa-users"></i> Gestionar Usuarios
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-success btn-block w-100 mb-2">
                                <i class="fas fa-lock"></i> Roles y Permisos
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.estadisticas') }}" class="btn btn-outline-info btn-block w-100 mb-2">
                                <i class="fas fa-chart-bar"></i> Estadísticas
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.logs') }}" class="btn btn-outline-secondary btn-block w-100 mb-2">
                                <i class="fas fa-file-alt"></i> Logs del Sistema
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.reportes') }}" class="btn btn-outline-danger btn-block w-100 mb-2">
                                <i class="fas fa-chart-pie"></i> Reportes
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.salud') }}" class="btn btn-outline-info btn-block w-100 mb-2">
                                <i class="fas fa-heartbeat"></i> Salud del Sistema
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">🎯 Panel de Control</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="{{ route('admin.respaldar') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-database"></i> Respaldar Base de Datos
                        </a>
                        <a href="{{ route('admin.usuarios.crear') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-user-plus"></i> Crear Usuario
                        </a>
                        <a href="{{ route('admin.estadisticas') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-chart-pie"></i> Ver Reportes
                        </a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">ℹ️ Información</h5>
                </div>
                <div class="card-body">
                    <p class="small mb-0">
                        <strong>Panel Administrador</strong><br>
                        Acceso completo al sistema. Gestiona usuarios, roles, permisos, 
                        realiza copias de seguridad y monitorea la salud general del sistema.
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
