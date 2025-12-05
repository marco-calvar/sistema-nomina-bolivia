@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">📋 Procesar Nómina Mensual</h1>
                <a href="{{ route('rrhh.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Seleccionar Período para Procesamiento</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('rrhh.nomina.ejecutar') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Período (YYYY-MM)</label>
                                    <input type="month" name="periodo" class="form-control" value="{{ date('Y-m') }}" required>
                                    <small class="text-muted">Selecciona el mes y año para procesar la nómina</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Descripción (opcional)</label>
                                    <input type="text" name="descripcion" class="form-control" placeholder="Ej: Nómina Regular Diciembre">
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Importante:</strong> 
                            <ul class="mb-0 mt-2">
                                <li>Se procesarán todos los empleados con estado <strong>Activo</strong></li>
                                <li>Se calcularán automáticamente: salario base, bonificaciones y deducciones</li>
                                <li>La nómina quedará en estado <strong>Procesada</strong> pendiente de autorización por Finanzas</li>
                                <li>Asegúrate que todos los parámetros salariales estén correctamente configurados</li>
                            </ul>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg" onclick="return confirm('¿Estás seguro de procesar la nómina para este período?')">
                                <i class="fas fa-play"></i> Procesar Nómina
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
