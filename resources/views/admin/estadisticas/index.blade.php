@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">📊 Estadísticas del Sistema</h1>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-left-primary">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Usuarios Registrados</h6>
                            <h3>{{ count($actividadUsuarios) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-left-success">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Empleados Activos</h6>
                            <h3>{{ collect($empleadosPorEscalafon)->sum() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-left-info">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Nóminas Procesadas</h6>
                            <h3>{{ collect($estadosNomina)->sum() }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5>Empleados por Escalafón</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                @forelse($empleadosPorEscalafon as $escalafon => $cantidad)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span>{{ $escalafon }}</span>
                                        <span class="badge bg-primary rounded-pill">{{ $cantidad }}</span>
                                    </li>
                                @empty
                                    <li class="list-group-item text-muted">Sin datos</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5>Estados de Nóminas</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Procesadas</span>
                                    <span class="badge bg-warning rounded-pill">{{ $estadosNomina['procesada'] ?? 0 }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Aprobadas</span>
                                    <span class="badge bg-success rounded-pill">{{ $estadosNomina['aprobada'] ?? 0 }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Rechazadas</span>
                                    <span class="badge bg-danger rounded-pill">{{ $estadosNomina['rechazada'] ?? 0 }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Canceladas</span>
                                    <span class="badge bg-secondary rounded-pill">{{ $estadosNomina['cancelada'] ?? 0 }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5>Actividad de Usuarios</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Usuario</th>
                                    <th>Rol</th>
                                    <th>Nóminas Procesadas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($actividadUsuarios as $actividad)
                                    <tr>
                                        <td><strong>{{ $actividad['nombre'] }}</strong></td>
                                        <td>{{ $actividad['rol'] }}</td>
                                        <td>
                                            <span class="badge bg-info rounded-pill">{{ $actividad['nominas_procesadas'] }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">Sin datos</td>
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
</style>
@endsection
