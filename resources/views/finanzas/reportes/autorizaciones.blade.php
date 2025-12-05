@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">📋 Historial de Autorizaciones</h1>
                <a href="{{ route('finanzas.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Nóminas Autorizadas</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Período</th>
                                    <th>Empleados</th>
                                    <th>Monto Total</th>
                                    <th>Usuario Autoriza</th>
                                    <th>Fecha Autorización</th>
                                    <th>Observaciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($operaciones as $op)
                                    @if($op->estado === 'aprobada')
                                        <tr>
                                            <td><strong>{{ $op->periodo }}</strong></td>
                                            <td>{{ $op->empleados_procesados }}</td>
                                            <td>Bs. {{ number_format($op->monto_total, 2) }}</td>
                                            <td>{{ $op->usuario->name ?? 'N/A' }}</td>
                                            <td>{{ $op->updated_at->format('d/m/Y H:i') }}</td>
                                            <td><small>{{ $op->observaciones ?? '---' }}</small></td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Sin autorizaciones registradas</td>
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
@endsection
