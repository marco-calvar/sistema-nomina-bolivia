@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">💰 Dashboard Finanzas</h1>
                <span class="badge bg-success">Autorización de Pagos</span>
            </div>
        </div>
    </div>

    <!-- Tarjetas de estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Nóminas Pendientes</h6>
                            <h3 class="mb-0">{{ $nominasPendientes }}</h3>
                        </div>
                        <i class="fas fa-hourglass-half fa-3x text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Nóminas Aprobadas</h6>
                            <h3 class="mb-0">{{ $nominasAprobadas }}</h3>
                        </div>
                        <i class="fas fa-check-circle fa-3x text-success opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Monto Pendiente</h6>
                            <h3 class="mb-0">Bs. {{ number_format($totalPendiente, 2) }}</h3>
                        </div>
                        <i class="fas fa-money-bill-wave fa-3x text-danger opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Acciones</h6>
                        </div>
                        <i class="fas fa-tasks fa-3x text-info opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Secciones principales -->
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">✅ Acciones Finanzas</h5>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <a href="{{ route('finanzas.nominas.revision') }}" class="btn btn-outline-warning btn-block w-100 mb-2">
                                <i class="fas fa-list-check"></i> Nóminas para Revisar
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('finanzas.historial') }}" class="btn btn-outline-info btn-block w-100 mb-2">
                                <i class="fas fa-history"></i> Historial Autorizaciones
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('finanzas.nominas.revision') }}?estado=aprobada" class="btn btn-outline-success btn-block w-100 mb-2">
                                <i class="fas fa-file-download"></i> Generar SIGEP
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('finanzas.reportes') }}" class="btn btn-outline-danger btn-block w-100 mb-2">
                                <i class="fas fa-chart-pie"></i> Reportes Financieros
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">📊 Resumen Financiero</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Pendiente Autorización</span>
                            <span class="badge bg-warning rounded-pill">{{ $nominasPendientes }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Aprobadas (Listas para SIGEP)</span>
                            <span class="badge bg-success rounded-pill">{{ $nominasAprobadas }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><strong>Monto Total Pendiente</strong></span>
                            <span class="badge bg-danger rounded-pill">Bs. {{ number_format($totalPendiente, 2) }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">ℹ️ Información</h5>
                </div>
                <div class="card-body">
                    <p class="small mb-0">
                        <strong>Panel Finanzas</strong><br>
                        Autoriza nóminas procesadas por RRHH, genera archivos SIGEP para pagos 
                        y mantén control de todos los movimientos financieros.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary { border-left: 4px solid #0d6efd !important; }
.border-left-success { border-left: 4px solid #198754 !important; }
.border-left-info { border-left: 4px solid #0dcaf0 !important; }
.border-left-warning { border-left: 4px solid #ffc107 !important; }
.border-left-danger { border-left: 4px solid #dc3545 !important; }
.btn-block { display: block; }
</style>
@endsection
