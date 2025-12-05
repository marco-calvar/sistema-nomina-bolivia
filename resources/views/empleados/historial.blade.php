@extends('layouts.app')

@section('title', 'Historial de Pagos')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-person"></i> {{ $empleado->nombre }}
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <p><strong>Cédula:</strong> {{ $empleado->cedula }}</p>
            </div>
            <div class="col-md-3">
                <p><strong>Cargo:</strong> {{ $empleado->cargo }}</p>
            </div>
            <div class="col-md-3">
                <p><strong>Escalafón:</strong> {{ $empleado->escalafon->nombre }}</p>
            </div>
            <div class="col-md-3">
                <p><strong>Estado:</strong> 
                    @if($empleado->estado === 'activo')
                        <span class="badge bg-success">Activo</span>
                    @else
                        <span class="badge bg-danger">{{ ucfirst($empleado->estado) }}</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Historial de Pagos</h5>
    </div>
    <div class="card-body">
        @if($detalles->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Período</th>
                        <th>Salario Base</th>
                        <th>Bonificaciones</th>
                        <th>Deducciones</th>
                        <th>Salario Líquido</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($detalles as $detalle)
                    <tr>
                        <td><strong>{{ $detalle->nomina->periodo }}</strong></td>
                        <td>Bs. {{ number_format($detalle->salario_base, 2) }}</td>
                        <td>
                            <span class="badge bg-success">
                                +Bs. {{ number_format($detalle->total_bonificaciones, 2) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-danger">
                                -Bs. {{ number_format($detalle->total_deducciones, 2) }}
                            </span>
                        </td>
                        <td><strong class="text-success">Bs. {{ number_format($detalle->salario_liquido, 2) }}</strong></td>
                        <td>{{ $detalle->created_at->format('d/m/Y') }}</td>
                        <td>
                            @if($detalle->comprobante)
                            <a href="{{ route('comprobante.descargar', $detalle->comprobante) }}" class="btn btn-sm btn-info" target="_blank">
                                <i class="bi bi-download"></i> PDF
                            </a>
                            @endif
                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modal{{ $detalle->id }}">
                                <i class="bi bi-eye"></i> Desglose
                            </button>
                        </td>
                    </tr>
                    
                    <!-- Modal de desglose -->
                    <div class="modal fade" id="modal{{ $detalle->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Desglose de Salario - {{ $detalle->nomina->periodo }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <h6>Bonificaciones</h6>
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Concepto</th>
                                                <th class="text-end">Monto</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><strong>Salario Base</strong></td>
                                                <td class="text-end"><strong>Bs. {{ number_format($detalle->salario_base, 2) }}</strong></td>
                                            </tr>
                                            @foreach($detalle->desglose['bonificaciones'] ?? [] as $bonif)
                                            <tr>
                                                <td>{{ $bonif['concepto'] }}</td>
                                                <td class="text-end">+Bs. {{ number_format($bonif['monto'], 2) }}</td>
                                            </tr>
                                            @endforeach
                                            <tr style="border-top: 2px solid #dee2e6;">
                                                <td><strong>Total Ganado</strong></td>
                                                <td class="text-end"><strong>Bs. {{ number_format($detalle->salario_base + $detalle->total_bonificaciones, 2) }}</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    
                                    <h6 class="mt-3">Deducciones</h6>
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Concepto</th>
                                                <th class="text-end">Monto</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($detalle->desglose['deducciones'] ?? [] as $deduc)
                                            <tr>
                                                <td>{{ $deduc['concepto'] }}</td>
                                                <td class="text-end">-Bs. {{ number_format($deduc['monto'], 2) }}</td>
                                            </tr>
                                            @endforeach
                                            <tr style="border-top: 2px solid #dee2e6;">
                                                <td><strong>Total Deducciones</strong></td>
                                                <td class="text-end"><strong>-Bs. {{ number_format($detalle->total_deducciones, 2) }}</strong></td>
                                            </tr>
                                            <tr style="border-top: 2px solid #dee2e6; background-color: #f0f0f0;">
                                                <td><strong>Salario Líquido a Pagar</strong></td>
                                                <td class="text-end"><strong style="color: #10b981; font-size: 16px;">Bs. {{ number_format($detalle->salario_liquido, 2) }}</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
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
        
        <div class="d-flex justify-content-center mt-4">
            {{ $detalles->links() }}
        </div>
        @else
        <div class="alert alert-info text-center" role="alert">
            <i class="bi bi-info-circle"></i> No hay historial de pagos
        </div>
        @endif
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('empleados.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>
@endsection
