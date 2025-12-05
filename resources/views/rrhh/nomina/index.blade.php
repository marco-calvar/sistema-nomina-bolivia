@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">📊 Histórico de Nóminas</h1>
                <a href="{{ route('rrhh.nomina.procesar') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Procesar Nueva Nómina
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Nóminas Procesadas</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Período</th>
                                    <th>Empleados Procesados</th>
                                    <th>Monto Total</th>
                                    <th>Estado</th>
                                    <th>Usuario RRHH</th>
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
                                            @if($nomina->estado === 'procesada')
                                                <span class="badge bg-warning">Procesada</span>
                                            @elseif($nomina->estado === 'aprobada')
                                                <span class="badge bg-success">Aprobada</span>
                                            @elseif($nomina->estado === 'rechazada')
                                                <span class="badge bg-danger">Rechazada</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($nomina->estado) }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $nomina->usuario->name ?? 'N/A' }}</td>
                                        <td>{{ $nomina->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('rrhh.nomina.detalle', $nomina) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> Ver
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No hay nóminas procesadas</td>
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
