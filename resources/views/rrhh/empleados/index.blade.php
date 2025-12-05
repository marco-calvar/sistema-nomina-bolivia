@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">👨‍💼 Listar Empleados</h1>
                <a href="{{ route('rrhh.empleados.crear') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Crear Empleado
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h5>Empleados Activos y Registrados</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Cédula</th>
                                    <th>Nombre Completo</th>
                                    <th>Escalafón</th>
                                    <th>Salario Base</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($empleados as $empleado)
                                    <tr>
                                        <td><strong>{{ $empleado->cedula }}</strong></td>
                                        <td>{{ $empleado->nombre }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $empleado->escalafon->nombre ?? 'N/A' }}</span>
                                        </td>
                                        <td>Bs. {{ number_format($empleado->salario_base, 2) }}</td>
                                        <td>
                                            @if($empleado->estado === 'activo')
                                                <span class="badge bg-success">Activo</span>
                                            @else
                                                <span class="badge bg-danger">Inactivo</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('rrhh.empleados.editar', $empleado) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('rrhh.empleados.estado', $empleado) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm {{ $empleado->estado === 'activo' ? 'btn-danger' : 'btn-success' }}">
                                                    <i class="fas fa-{{ $empleado->estado === 'activo' ? 'ban' : 'check' }}"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No hay empleados registrados</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($empleados->hasPages())
                        <nav class="mt-4">
                            {{ $empleados->links() }}
                        </nav>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
