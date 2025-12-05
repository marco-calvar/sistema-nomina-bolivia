@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">🔍 Auditar Nómina - Período {{ $nomina->periodo }}</h1>
                <a href="{{ route('auditor.nominas.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <!-- Información general de la nómina -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Período</h6>
                            <h4>{{ $nomina->periodo }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Procesado Por</h6>
                            <h6>{{ $usuario->name ?? 'N/A' }}</h6>
                            <small class="text-muted">{{ $usuario->role->nombre ?? 'N/A' }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Estado Actual</h6>
                            <span class="badge bg-{{ $nomina->estado === 'aprobada' ? 'success' : ($nomina->estado === 'rechazada' ? 'danger' : 'warning') }} fs-6">
                                {{ ucfirst($nomina->estado) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Fecha Procesamiento</h6>
                            <h6>{{ $nomina->created_at->format('d/m/Y H:i') }}</h6>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estadísticas resumidas -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-left-info">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Empleados Procesados</h6>
                            <h3>{{ $estadisticas['total_empleados'] }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-success">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Base Salarial</h6>
                            <h4>Bs. {{ number_format($estadisticas['total_base'], 2) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-warning">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Bonificaciones</h6>
                            <h4>Bs. {{ number_format($estadisticas['total_bonificaciones'], 2) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-danger">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Deducciones</h6>
                            <h4>Bs. {{ number_format($estadisticas['total_deducciones'], 2) }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detalle por empleado -->
            <div class="card">
                <div class="card-header">
                    <h5>Detalle Liquidaciones por Empleado</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Cédula</th>
                                    <th>Nombre</th>
                                    <th>Cargo</th>
                                    <th>Base</th>
                                    <th>Bonif.</th>
                                    <th>Deduc.</th>
                                    <th>Líquido</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($detalles as $detalle)
                                    <tr>
                                        <td><strong>{{ $detalle->empleado->cedula }}</strong></td>
                                        <td>{{ $detalle->empleado->nombre }}</td>
                                        <td><small>{{ $detalle->empleado->escalafon->nombre ?? 'N/A' }}</small></td>
                                        <td>Bs. {{ number_format($detalle->salario_base, 2) }}</td>
                                        <td>Bs. {{ number_format($detalle->total_bonificaciones, 2) }}</td>
                                        <td>Bs. {{ number_format($detalle->total_deducciones, 2) }}</td>
                                        <td><strong>Bs. {{ number_format($detalle->salario_liquido, 2) }}</strong></td>
                                        <td>
                                            <a href="{{ route('auditor.empleado.verificar', [$nomina, $detalle->empleado]) }}" class="btn btn-xs btn-info">
                                                <i class="fas fa-search"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="3">TOTALES</th>
                                    <th>Bs. {{ number_format($estadisticas['total_base'], 2) }}</th>
                                    <th>Bs. {{ number_format($estadisticas['total_bonificaciones'], 2) }}</th>
                                    <th>Bs. {{ number_format($estadisticas['total_deducciones'], 2) }}</th>
                                    <th><strong>Bs. {{ number_format($estadisticas['total_liquido'], 2) }}</strong></th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-info { border-left: 4px solid #0dcaf0 !important; }
.border-left-success { border-left: 4px solid #198754 !important; }
.border-left-warning { border-left: 4px solid #ffc107 !important; }
.border-left-danger { border-left: 4px solid #dc3545 !important; }
.btn-xs { padding: 0.2rem 0.4rem; font-size: 0.7rem; }
</style>
@endsection
