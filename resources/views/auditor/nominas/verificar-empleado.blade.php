@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">🔍 Verificar Empleado - {{ $empleado->nombre }}</h1>
                <a href="{{ route('auditor.nominas.auditar', $nomina) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <!-- Datos del empleado -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="text-muted">Cédula</h6>
                            <h5>{{ $empleado->cedula }}</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="text-muted">Cargo</h6>
                            <h5>{{ $empleado->escalafon->nombre ?? 'N/A' }}</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="text-muted">Estado</h6>
                            <span class="badge {{ $empleado->estado === 'activo' ? 'bg-success' : 'bg-danger' }} fs-6">
                                {{ ucfirst($empleado->estado) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detalles de la liquidación -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5>Liquidación para el período {{ $nomina->periodo }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Salario Base</h6>
                            <h4>Bs. {{ number_format($detalle->salario_base, 2) }}</h4>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Total Bonificaciones</h6>
                            <h4 class="text-success">+ Bs. {{ number_format($detalle->total_bonificaciones, 2) }}</h4>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Total Deducciones</h6>
                            <h4 class="text-danger">- Bs. {{ number_format($detalle->total_deducciones, 2) }}</h4>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Salario Líquido</h6>
                            <h3 class="text-primary"><strong>Bs. {{ number_format($detalle->salario_liquido, 2) }}</strong></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desglose detallado -->
            @if($desglose && is_array($desglose))
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5>Desglose Detallado</h5>
                    </div>
                    <div class="card-body">
                        <pre style="background-color: #f5f5f5; padding: 15px; border-radius: 5px;">{{ json_encode($desglose, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
