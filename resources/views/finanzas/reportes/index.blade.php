@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">📊 Reportes Financieros</h1>
                <a href="{{ route('finanzas.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-left-info">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Total Autorizado</h6>
                            <h3>Bs. {{ number_format($reportes['totalAutorizado'] ?? 0, 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-warning">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Total Pendiente</h6>
                            <h3>Bs. {{ number_format($reportes['totalPendiente'] ?? 0, 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-success">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Nóminas Mes</h6>
                            <h3>{{ $reportes['nominasMes'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-danger">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Total General</h6>
                            <h3>Bs. {{ number_format(($reportes['totalAutorizado'] ?? 0) + ($reportes['totalPendiente'] ?? 0), 2) }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Resumen Financiero</h5>
                </div>
                <div class="card-body">
                    <p class="lead">Estadísticas de nóminas autorizadas y pendientes por autorizar en el sistema.</p>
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
</style>
@endsection
