@extends('layouts.app')

@section('title', 'Procesar Nómina')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-calculator"></i> Procesar Nómina Mensual</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('nomina.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="periodo" class="form-label">Período <span class="text-danger">*</span></label>
                        <input type="month" class="form-control @error('periodo') is-invalid @enderror" id="periodo" name="periodo" 
                               value="{{ old('periodo', now()->format('Y-m')) }}" required>
                        <small class="text-muted d-block mt-2">
                            <i class="bi bi-info-circle"></i> Formato: YYYY-MM (ej: 2024-12)
                        </small>
                        @error('periodo')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="bi bi-hourglass-split"></i> Información del Procesamiento</h6>
                        <ul class="mb-0">
                            <li>Se procesarán todos los empleados con estado <strong>activo</strong></li>
                            <li>El cálculo incluye bonificaciones y deducciones según normativa</li>
                            <li>Se generarán comprobantes PDF individuales</li>
                            <li>El proceso puede tomar algunos minutos según cantidad de empleados</li>
                        </ul>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-play-circle"></i> Iniciar Procesamiento
                        </button>
                        <a href="{{ route('nomina.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightbulb"></i> Ayuda</h5>
            </div>
            <div class="card-body">
                <h6>¿Qué sucede al procesar?</h6>
                <ol>
                    <li>El sistema valida que el período no esté procesado</li>
                    <li>Obtiene todos los empleados activos</li>
                    <li>Calcula salario: Base + Bonificaciones - Deducciones</li>
                    <li>Genera comprobante individual para cada empleado</li>
                    <li>Registra todo en la base de datos</li>
                </ol>
                
                <h6 class="mt-3">Bonificaciones Aplicadas</h6>
                <ul>
                    <li><strong>Antigüedad:</strong> +5% (si ≥ 5 años de servicio)</li>
                    <li><strong>Titulación:</strong> +10% (si tiene Magister)</li>
                    <li><strong>Zona Rural:</strong> +8% (si trabaja en zona rural)</li>
                </ul>
                
                <h6 class="mt-3">Deducciones Aplicadas</h6>
                <ul>
                    <li><strong>Ley:</strong> ~10% (RC-IVA, AFP y otros)</li>
                    <li><strong>Judicial:</strong> Si aplica según registros</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
