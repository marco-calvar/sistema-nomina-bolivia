@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">📋 Listar Nóminas para Auditoría</h1>
                <a href="{{ route('auditor.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Nóminas Registradas en el Sistema</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <form action="{{ route('auditor.nominas.index') }}" method="GET" class="row g-2">
                            <div class="col-md-3">
                                <select name="estado" class="form-control">
                                    <option value="">Todos los estados</option>
                                    <option value="procesada" {{ request('estado') === 'procesada' ? 'selected' : '' }}>Procesada</option>
                                    <option value="aprobada" {{ request('estado') === 'aprobada' ? 'selected' : '' }}>Aprobada</option>
                                    <option value="rechazada" {{ request('estado') === 'rechazada' ? 'selected' : '' }}>Rechazada</option>
                                    <option value="cancelada" {{ request('estado') === 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="month" name="periodo" class="form-control" value="{{ request('periodo') }}">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-filter"></i> Filtrar
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Período</th>
                                    <th>Empleados</th>
                                    <th>Monto Total</th>
                                    <th>Estado</th>
                                    <th>Usuario</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($nominas as $nomina)
                                    <tr>
                                        <td><strong>{{ $nomina->periodo }}</strong></td>
                                        <td>{{ $nomina->empleados_procesados }}</td>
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
                                        <td>{{ $nomina->usuario->name ?? 'N/A' }}</td>
                                        <td>{{ $nomina->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('auditor.nominas.auditar', $nomina) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-microscope"></i> Auditar
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No hay nóminas registradas</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($nominas->hasPages())
                        <nav class="mt-4">
                            {{ $nominas->links() }}
                        </nav>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
