@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">📊 Reportes RRHH</h1>
                <a href="{{ route('rrhh.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-left-primary">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Empleados Activos</h6>
                            <h3>0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-left-success">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Total Nóminas</h6>
                            <h3>0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-left-info">
                        <div class="card-body">
                            <h6 class="text-muted mb-1">Monto Procesado</h6>
                            <h3>Bs. 0.00</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Estadísticas de RRHH</h5>
                </div>
                <div class="card-body">
                    <p class="lead">Sección de reportes en desarrollo.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary { border-left: 4px solid #0d6efd !important; }
.border-left-success { border-left: 4px solid #198754 !important; }
.border-left-info { border-left: 4px solid #0dcaf0 !important; }
</style>
@endsection
