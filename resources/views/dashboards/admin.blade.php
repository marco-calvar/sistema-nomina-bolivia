@extends('layouts.app')

@section('title', 'Administrador - Panel de Control')

@section('content')
<div class="container-fluid">
    
    <!-- KPIs del Sistema -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">Empleados Activos</h6>
                    <h3 class="mb-0">{{ $totalEmpleados }}</h3>
                    <small>En la base de datos</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title">Usuarios del Sistema</h6>
                    <h3 class="mb-0">{{ $totalUsuarios }}</h3>
                    <small>Cuentas de acceso</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title">Nóminas Procesadas</h6>
                    <h3 class="mb-0">{{ $totalNominas }}</h3>
                    <small>Históricas</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h6 class="card-title">Roles Configurados</h6>
                    <h3 class="mb-0">5</h3>
                    <small>Del sistema</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Administración de Usuarios -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-people"></i> Gestión de Usuarios</h5>
                        <a href="{{ route('usuarios.create') }}" class="btn btn-sm btn-success">
                            <i class="bi bi-plus-circle"></i> Nuevo Usuario
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Usuario</th>
                                    <th>Email</th>
                                    <th>Rol</th>
                                    <th>Estado</th>
                                    <th>Fecha Creación</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($usuarios as $usuario)
                                <tr>
                                    <td><strong>{{ $usuario->name }}</strong></td>
                                    <td>{{ $usuario->email }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $usuario->role->nombre ?? 'Sin rol' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">Activo</span>
                                    </td>
                                    <td>{{ $usuario->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editUserModal" onclick="editUser({{ $usuario->id }})">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteUser({{ $usuario->id }})">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No hay usuarios</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Configuración del Sistema -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="bi bi-gear"></i> Configuración</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="bi bi-shield-check"></i> Configurar Parámetros de Cálculo
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="bi bi-database"></i> Mantenimiento de Base de Datos
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="bi bi-key"></i> Gestionar Permisos
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="bi bi-gear-fill"></i> Configuración General del Sistema
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Estado del Sistema</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-6">
                            <strong>Base de Datos:</strong>
                            <span class="badge bg-success">Conectada</span>
                        </div>
                        <div class="col-6">
                            <strong>Versión:</strong>
                            <span class="badge bg-secondary">1.0.0</span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <strong>Almacenamiento:</strong>
                            <span class="badge bg-success">Disponible</span>
                        </div>
                        <div class="col-6">
                            <strong>API:</strong>
                            <span class="badge bg-success">Operativo</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Resumen de Actividad -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Actividad Reciente del Sistema</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <span class="badge bg-primary">{{ date('H:i') }}</span>
                            <strong>Nómina procesada</strong> - Usuario: RRHH
                        </div>
                        <div class="timeline-item">
                            <span class="badge bg-success">{{ date('H:i', strtotime('-1 hour')) }}</span>
                            <strong>Nómina autorizada</strong> - Usuario: Finanzas
                        </div>
                        <div class="timeline-item">
                            <span class="badge bg-info">{{ date('H:i', strtotime('-2 hours')) }}</span>
                            <strong>Empleado creado</strong> - Usuario: RRHH
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Modal para Editar Usuario -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="userName">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" id="userEmail">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rol</label>
                        <select class="form-select" id="userRole">
                            <option value="">Seleccionar rol...</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="saveUser()">Guardar</button>
            </div>
        </div>
    </div>
</div>

<style>
    .timeline {
        position: relative;
    }
    .timeline-item {
        padding-left: 30px;
        margin-bottom: 15px;
        border-left: 2px solid #dee2e6;
        padding-top: 5px;
    }
</style>
@endsection
