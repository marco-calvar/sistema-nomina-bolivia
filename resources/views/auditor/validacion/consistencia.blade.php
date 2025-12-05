@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">📊 Validación de Consistencia</h1>
                <a href="{{ route('auditor.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            @if(count($inconsistencias) > 0)
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    Se encontraron <strong>{{ count($inconsistencias) }}</strong> inconsistencias en los datos.
                </div>

                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5>Inconsistencias Detectadas</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tipo</th>
                                        <th>Empleado</th>
                                        <th>Cédula</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($inconsistencias as $inconsistencia)
                                        <tr>
                                            <td><span class="badge bg-warning">{{ $inconsistencia['tipo'] }}</span></td>
                                            <td>{{ $inconsistencia['empleado'] }}</td>
                                            <td>{{ $inconsistencia['cedula'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    ✓ Todos los datos son consistentes y válidos.
                </div>

                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5>Empleados Validados</h5>
                    </div>
                    <div class="card-body">
                        <p>Total de empleados validados: <strong>{{ count($empleados) }}</strong></p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
