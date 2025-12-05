@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">📋 Registro de Operaciones</h1>
                <a href="{{ route('auditor.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Log de Operaciones del Sistema</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th>Período</th>
                                    <th>Usuario</th>
                                    <th>Empleados</th>
                                    <th>Monto</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($operaciones as $op)
                                    <tr>
                                        <td>{{ $op->periodo }}</td>
                                        <td>{{ $op->usuario->name ?? 'N/A' }}</td>
                                        <td>{{ $op->empleados_procesados }}</td>
                                        <td>Bs. {{ number_format($op->monto_total, 2) }}</td>
                                        <td><span class="badge bg-info">{{ $op->estado }}</span></td>
                                        <td>{{ $op->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Sin operaciones registradas</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($operaciones->hasPages())
                        <nav class="mt-4">
                            {{ $operaciones->links() }}
                        </nav>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
