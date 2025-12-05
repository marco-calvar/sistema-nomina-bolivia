@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">✅ Nóminas para Autorizar</h1>
                <a href="{{ route('finanzas.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver al Dashboard
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Nóminas Pendientes de Autorización</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Período</th>
                                    <th>Empleados</th>
                                    <th>Monto Total</th>
                                    <th>Estado</th>
                                    <th>Procesado Por</th>
                                    <th>Fecha Procesamiento</th>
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
                                            <span class="badge bg-warning">{{ ucfirst($nomina->estado) }}</span>
                                        </td>
                                        <td>{{ $nomina->usuario->name ?? 'N/A' }}</td>
                                        <td>{{ $nomina->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('finanzas.nominas.autorizar', $nomina) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-search"></i> Revisar
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            <i class="fas fa-check-circle"></i> Todas las nóminas han sido autorizadas
                                        </td>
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
