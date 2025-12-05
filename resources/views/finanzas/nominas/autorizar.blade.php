@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">📋 Autorizar Nómina - Período {{ $nomina->periodo }}</h1>
                <a href="{{ route('finanzas.nominas.revision') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Resumen de la nómina -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-left-info">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Empleados Procesados</h6>
                            <h3>{{ $nomina->empleados_procesados }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-success">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Total Salarios Base</h6>
                            <h3>Bs. {{ number_format($estadisticas['total_base'], 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-warning">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Total Bonificaciones</h6>
                            <h3>Bs. {{ number_format($estadisticas['total_bonificaciones'], 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-danger">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Total Deducciones</h6>
                            <h3>Bs. {{ number_format($estadisticas['total_deducciones'], 2) }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detalle de empleados -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Detalle por Empleado</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Cédula</th>
                                    <th>Nombre</th>
                                    <th>Cargo</th>
                                    <th>Salario Base</th>
                                    <th>Bonificaciones</th>
                                    <th>Deducciones</th>
                                    <th>Salario Líquido</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($detalles as $detalle)
                                    <tr>
                                        <td>{{ $detalle->empleado->cedula }}</td>
                                        <td>{{ $detalle->empleado->nombre }}</td>
                                        <td>{{ $detalle->empleado->escalafon->nombre ?? 'N/A' }}</td>
                                        <td>Bs. {{ number_format($detalle->salario_base, 2) }}</td>
                                        <td>Bs. {{ number_format($detalle->total_bonificaciones, 2) }}</td>
                                        <td>Bs. {{ number_format($detalle->total_deducciones, 2) }}</td>
                                        <td><strong>Bs. {{ number_format($detalle->salario_liquido, 2) }}</strong></td>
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
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Acciones de autorización -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-success">
                        <div class="card-header bg-success text-white">
                            <h5>✅ Autorizar Nómina</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('finanzas.nominas.autorizar.post', $nomina) }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label class="form-label">Observaciones (opcional)</label>
                                    <textarea name="observaciones" class="form-control" rows="3" placeholder="Ej: Nómina revisada y conforme..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-success btn-block w-100" onclick="return confirm('¿Autorizar esta nómina?')">
                                    <i class="fas fa-check"></i> Autorizar y Aprobar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-danger">
                        <div class="card-header bg-danger text-white">
                            <h5>❌ Rechazar Nómina</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('finanzas.nominas.rechazar', $nomina) }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label class="form-label">Motivo del Rechazo</label>
                                    <textarea name="motivo_rechazo" class="form-control" rows="3" placeholder="Describe por qué rechazas esta nómina..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-danger btn-block w-100" onclick="return confirm('¿Rechazar esta nómina?')">
                                    <i class="fas fa-times"></i> Rechazar
                                </button>
                            </form>
                        </div>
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
.btn-block { display: block; }
</style>
@endsection
