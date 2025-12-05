@extends('layouts.app')

@section('title', 'Mi Portal de Salarios')

@section('content')
<div class="container-fluid">
    
    <!-- Card de Información del Empleado -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-person-badge"></i> Mi Información
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Nombre:</strong></td>
                            <td>{{ $empleado->nombre }}</td>
                        </tr>
                        <tr>
                            <td><strong>Cédula:</strong></td>
                            <td>{{ $empleado->cedula }}</td>
                        </tr>
                        <tr>
                            <td><strong>Cargo:</strong></td>
                            <td>{{ $empleado->cargo }}</td>
                        </tr>
                        <tr>
                            <td><strong>Escalafón:</strong></td>
                            <td>{{ $empleado->escalafon->nombre }}</td>
                        </tr>
                        <tr>
                            <td><strong>Zona:</strong></td>
                            <td>{{ ucfirst($empleado->zona) }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-cash-coin"></i> Datos Salariales
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Salario Base:</strong></td>
                            <td class="text-end">Bs. {{ number_format($empleado->salario_base, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Antigüedad:</strong></td>
                            <td>{{ $empleado->antiguedad_en_anos }} años</td>
                        </tr>
                        <tr>
                            <td><strong>Departamento:</strong></td>
                            <td>{{ $empleado->departamento }}</td>
                        </tr>
                        <tr>
                            <td><strong>Estado:</strong></td>
                            <td>
                                <span class="badge bg-success">{{ ucfirst($empleado->estado) }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Mis Comprobantes de Pago -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-receipt"></i> Mis Comprobantes de Pago
                </div>
                <div class="card-body">
                    @if($detallesNomina->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Período</th>
                                    <th>Salario Base</th>
                                    <th>Bonificaciones</th>
                                    <th>Descuentos</th>
                                    <th>Salario Líquido</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($detallesNomina as $detalle)
                                <tr>
                                    <td>
                                        <strong>{{ $detalle->nomina->periodo }}</strong>
                                    </td>
                                    <td>Bs. {{ number_format($detalle->salario_base, 2, ',', '.') }}</td>
                                    <td>
                                        <span class="badge bg-success">
                                            Bs. {{ number_format($detalle->total_bonificaciones, 2, ',', '.') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning">
                                            Bs. {{ number_format($detalle->total_deducciones, 2, ',', '.') }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong class="text-primary">
                                            Bs. {{ number_format($detalle->salario_liquido, 2, ',', '.') }}
                                        </strong>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                                data-bs-target="#detalleModal{{ $detalle->id }}">
                                            <i class="bi bi-eye"></i> Ver
                                        </button>
                                    </td>
                                </tr>
                                
                                <!-- Modal de Detalles -->
                                <div class="modal fade" id="detalleModal{{ $detalle->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Detalle - Período {{ $detalle->nomina->periodo }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <h6 class="mb-3">Desglose Salarial</h6>
                                                
                                                @php
                                                    $desglose = is_string($detalle->desglose) 
                                                        ? json_decode($detalle->desglose, true)
                                                        : $detalle->desglose;
                                                @endphp
                                                
                                                @if($desglose)
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6 class="text-success">Conceptos de Ganancia</h6>
                                                        <table class="table table-sm">
                                                            <tr>
                                                                <td>Salario Base:</td>
                                                                <td class="text-end">Bs. {{ number_format($desglose['salario_base'] ?? 0, 2, ',', '.') }}</td>
                                                            </tr>
                                                            @if(isset($desglose['bonificaciones']) && count($desglose['bonificaciones']) > 0)
                                                                @foreach($desglose['bonificaciones'] as $bonif)
                                                                <tr>
                                                                    <td>{{ $bonif['nombre'] ?? 'Bonificación' }}:</td>
                                                                    <td class="text-end">Bs. {{ number_format($bonif['monto'] ?? 0, 2, ',', '.') }}</td>
                                                                </tr>
                                                                @endforeach
                                                            @endif
                                                            <tr class="border-top">
                                                                <td><strong>Total Ganancia:</strong></td>
                                                                <td class="text-end"><strong>Bs. {{ number_format(($desglose['salario_base'] ?? 0) + ($desglose['total_bonificaciones'] ?? 0), 2, ',', '.') }}</strong></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                    
                                                    <div class="col-md-6">
                                                        <h6 class="text-danger">Descuentos</h6>
                                                        <table class="table table-sm">
                                                            @if(isset($desglose['deducciones']) && count($desglose['deducciones']) > 0)
                                                                @foreach($desglose['deducciones'] as $deduccion)
                                                                <tr>
                                                                    <td>{{ $deduccion['nombre'] ?? 'Descuento' }}:</td>
                                                                    <td class="text-end">Bs. {{ number_format($deduccion['monto'] ?? 0, 2, ',', '.') }}</td>
                                                                </tr>
                                                                @endforeach
                                                            @endif
                                                            <tr class="border-top">
                                                                <td><strong>Total Descuentos:</strong></td>
                                                                <td class="text-end"><strong>Bs. {{ number_format($desglose['total_deducciones'] ?? 0, 2, ',', '.') }}</strong></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                                
                                                <hr>
                                                
                                                <div class="text-center">
                                                    <h5 class="text-primary">
                                                        Salario Líquido: <strong>Bs. {{ number_format($desglose['salario_liquido'] ?? 0, 2, ',', '.') }}</strong>
                                                    </h5>
                                                </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Aún no hay comprobantes de pago procesados para ti.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('styles')
<style>
    .table td {
        vertical-align: middle;
    }
</style>
@endsection
