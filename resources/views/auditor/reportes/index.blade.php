@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">📊 Reportes de Auditoría</h1>
                <a href="{{ route('auditor.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-left-primary">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Total de Nóminas</h6>
                            <h3>{{ $estadisticas['total_nóminas'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-success">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Monto Procesado</h6>
                            <h3>Bs. {{ number_format($estadisticas['monto_total_procesado'] ?? 0, 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-warning">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Promedio/Nómina</h6>
                            <h3>Bs. {{ number_format($estadisticas['promedio_por_nomina'] ?? 0, 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-info">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Empleados Procesados</h6>
                            <h3>{{ $estadisticas['empleados_procesados'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5>Distribución de Estados</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Procesadas</span>
                                    <span class="badge bg-warning rounded-pill">{{ $distribucion['procesada'] ?? 0 }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Aprobadas</span>
                                    <span class="badge bg-success rounded-pill">{{ $distribucion['aprobada'] ?? 0 }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Rechazadas</span>
                                    <span class="badge bg-danger rounded-pill">{{ $distribucion['rechazada'] ?? 0 }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Canceladas</span>
                                    <span class="badge bg-secondary rounded-pill">{{ $distribucion['cancelada'] ?? 0 }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5>Análisis de Cumplimiento</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Tasa de Aprobación:</strong></p>
                            @if(($estadisticas['total_nóminas'] ?? 0) > 0)
                                @php
                                    $tasaAprobacion = (($distribucion['aprobada'] ?? 0) / $estadisticas['total_nóminas']) * 100;
                                @endphp
                                <div class="progress mb-3">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $tasaAprobacion }}%" aria-valuenow="{{ $tasaAprobacion }}" aria-valuemin="0" aria-valuemax="100">
                                        {{ round($tasaAprobacion, 1) }}%
                                    </div>
                                </div>
                            @else
                                <p class="text-muted">Sin datos</p>
                            @endif

                            <p><strong>Nóminas Sin Aprobación:</strong></p>
                            <div class="progress mb-3">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: {{ (($distribucion['procesada'] ?? 0) / ($estadisticas['total_nóminas'] ?? 1)) * 100 }}%" aria-valuenow="{{ (($distribucion['procesada'] ?? 0) / ($estadisticas['total_nóminas'] ?? 1)) * 100 }}" aria-valuemin="0" aria-valuemax="100">
                                    {{ $distribucion['procesada'] ?? 0 }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary { border-left: 4px solid #0d6efd !important; }
.border-left-success { border-left: 4px solid #198754 !important; }
.border-left-warning { border-left: 4px solid #ffc107 !important; }
.border-left-info { border-left: 4px solid #0dcaf0 !important; }
</style>
@endsection
