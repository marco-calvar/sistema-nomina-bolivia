@extends('layouts.app')

@section('title', 'Detalles de Nómina')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <div class="row">
            <div class="col-md-8">
                <h5 class="mb-0"><i class="bi bi-file-text"></i> Nómina {{ $nomina->periodo }}</h5>
            </div>
            <div class="col-md-4 text-end">
                @if($nomina->estado === 'completado')
                    <span class="badge bg-success p-2"><i class="bi bi-check-circle"></i> Completado</span>
                @elseif($nomina->estado === 'error')
                    <span class="badge bg-danger p-2"><i class="bi bi-x-circle"></i> Error</span>
                @else
                    <span class="badge bg-warning p-2"><i class="bi bi-hourglass-split"></i> {{ ucfirst($nomina->estado) }}</span>
                @endif
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <p><strong>Período:</strong><br>{{ $nomina->periodo }}</p>
            </div>
            <div class="col-md-3">
                <p><strong>Procesada:</strong><br>{{ $nomina->fecha_procesamiento ? date('d/m/Y H:i', strtotime($nomina->fecha_procesamiento)) : 'Pendiente' }}</p>
            </div>
            <div class="col-md-3">
                <p><strong>Usuario:</strong><br>{{ $nomina->usuario->name ?? 'Sistema' }}</p>
            </div>
            <div class="col-md-3">
                <p><strong>Empleados:</strong><br>{{ $nomina->empleados_procesados }}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <p><strong>Monto Total:</strong><br><span style="font-size: 20px; color: #10b981;">Bs. {{ number_format($nomina->monto_total, 2) }}</span></p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-list"></i> Liquidaciones Individuales</h5>
        <div>
            <a href="{{ route('nomina.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($detalles->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Cédula</th>
                        <th>Empleado</th>
                        <th>Cargo</th>
                        <th>Salario Base</th>
                        <th>Bonificaciones</th>
                        <th>Deducciones</th>
                        <th>Salario Líquido</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($detalles as $detalle)
                    <tr>
                        <td><strong>{{ $detalle->empleado->cedula }}</strong></td>
                        <td>{{ $detalle->empleado->nombre }}</td>
                        <td>{{ $detalle->empleado->cargo }}</td>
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
                        <td><strong style="color: #10b981;">Bs. {{ number_format($detalle->salario_liquido, 2) }}</strong></td>
                        <td>
                            @if($detalle->comprobante)
                            <a href="{{ route('comprobante.descargar', $detalle->comprobante) }}" class="btn btn-sm btn-info" target="_blank">
                                <i class="bi bi-download"></i>
                            </a>
                            @endif
                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#detalleModal{{ $detalle->id }}">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Todos los modales fuera de la tabla -->
        @foreach($detalles as $detalle)
        <div class="modal fade" id="detalleModal{{ $detalle->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $detalle->empleado->nombre }} - {{ $nomina->periodo }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-sm">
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
                            @foreach($detalle->desglose['deducciones'] ?? [] as $deduc)
                            <tr>
                                <td>{{ $deduc['concepto'] }}</td>
                                <td class="text-end">-Bs. {{ number_format($deduc['monto'], 2) }}</td>
                            </tr>
                            @endforeach
                            <tr style="border-top: 2px solid #dee2e6; background-color: #f0f0f0;">
                                <td><strong>Salario Líquido a Pagar</strong></td>
                                <td class="text-end"><strong style="color: #10b981; font-size: 16px;">Bs. {{ number_format($detalle->salario_liquido, 2) }}</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        
        <div class="d-flex justify-content-center mt-4">
            {{ $detalles->links() }}
        </div>
        @else
        <div class="alert alert-warning text-center">
            <i class="bi bi-exclamation-triangle"></i> No hay detalles para mostrar
        </div>
        @endif
    </div>
</div>
@endsection
