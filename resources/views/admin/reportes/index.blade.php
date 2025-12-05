@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">📊 Reportes del Sistema</h1>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
    </div>

    <!-- Tarjetas de resumen -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total de Usuarios</h6>
                            <h3 class="mb-0">{{ $totalUsuarios }}</h3>
                        </div>
                        <i class="fas fa-users fa-3x text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total de Empleados</h6>
                            <h3 class="mb-0">{{ $totalEmpleados }}</h3>
                        </div>
                        <i class="fas fa-id-badge fa-3x text-success opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total de Nóminas</h6>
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
                            <h6 class="text-muted mb-1">Monto Total Procesado</h6>
                            <h3 class="mb-0">Bs. {{ number_format($montoTotalProcessado, 0) }}</h3>
                        </div>
                        <i class="fas fa-money-bill-wave fa-3x text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estado de Nóminas -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📈 Estado de Nóminas</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-hourglass-half"></i> Procesadas</span>
                            <span class="badge bg-warning rounded-pill">{{ $nominasPorEstado['procesada'] ?? 0 }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-check-circle"></i> Aprobadas</span>
                            <span class="badge bg-success rounded-pill">{{ $nominasPorEstado['aprobada'] ?? 0 }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-times-circle"></i> Rechazadas</span>
                            <span class="badge bg-danger rounded-pill">{{ $nominasPorEstado['rechazada'] ?? 0 }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-trash"></i> Canceladas</span>
                            <span class="badge bg-secondary rounded-pill">{{ $nominasPorEstado['cancelada'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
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
                            <p class="text-muted">No hay datos</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Empleados -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">🏆 Top 10 Empleados por Monto Pagado</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Nombre del Empleado</th>
                                    <th>Cédula</th>
                                    <th>Total Pagado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topEmpleados as $index => $item)
                                    @if($item->empleado)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item->empleado->nombre }}</td>
                                            <td>{{ $item->empleado->cedula }}</td>
                                            <td><strong>Bs. {{ number_format($item->total_pagado, 2) }}</strong></td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Sin datos</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Nóminas Recientes -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">📋 Últimas 10 Nóminas</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Período</th>
                                    <th>Usuario</th>
                                    <th>Empleados</th>
                                    <th>Monto Total</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($nominasRecientes as $nomina)
                                    <tr>
                                        <td><strong>{{ $nomina->periodo }}</strong></td>
                                        <td>{{ $nomina->usuario ? $nomina->usuario->name : 'N/A' }}</td>
                                        <td>{{ $nomina->empleados_procesados ?? 0 }}</td>
                                        <td>Bs. {{ number_format($nomina->monto_total, 2) }}</td>
                                        <td>
                                            @switch($nomina->estado)
                                                @case('procesada')
                                                    <span class="badge bg-warning">Procesada</span>
                                                    @break
                                                @case('aprobada')
                                                    <span class="badge bg-success">Aprobada</span>
                                                    @break
                                                @case('rechazada')
                                                    <span class="badge bg-danger">Rechazada</span>
                                                    @break
                                                @case('cancelada')
                                                    <span class="badge bg-secondary">Cancelada</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-info">{{ $nomina->estado }}</span>
                                            @endswitch
                                        </td>
                                        <td>{{ $nomina->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Sin datos</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Usuarios Creados Recientemente -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">👤 Usuarios Creados en los Últimos 7 Días</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Rol</th>
                                    <th>Fecha de Creación</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($actividadUsuarios as $usuario)
                                    <tr>
                                        <td>{{ $usuario->name }}</td>
                                        <td>{{ $usuario->email }}</td>
                                        <td>
                                            @if($usuario->role)
                                                <span class="badge bg-primary">{{ $usuario->role->nombre }}</span>
                                            @else
                                                <span class="badge bg-secondary">Sin Rol</span>
                                            @endif
                                        </td>
                                        <td>{{ $usuario->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Sin usuarios nuevos en los últimos 7 días</td>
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

<style>
.border-left-primary { border-left: 4px solid #0d6efd !important; }
.border-left-success { border-left: 4px solid #198754 !important; }
.border-left-info { border-left: 4px solid #0dcaf0 !important; }
.border-left-warning { border-left: 4px solid #ffc107 !important; }
</style>
@endsection
