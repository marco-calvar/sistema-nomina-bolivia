@extends('layouts.app')

@section('title', 'Finanzas - Autorización de Pagos')

@section('content')
<div class="container-fluid">
    
    <!-- KPIs de Finanzas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">Nóminas Autorizadas</h6>
                    <h3 class="mb-0">{{ $nominasAutorizadas }}</h3>
                    <small>Listas para pago</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-title">En Revisión</h6>
                    <h3 class="mb-0">{{ $nominasEnRevision }}</h3>
                    <small>Pendiente de aprobación</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6 class="card-title">Rechazadas</h6>
                    <h3 class="mb-0">{{ $nominasRechazadas }}</h3>
                    <small>Requieren corrección</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title">Total a Desembolsar</h6>
                    <h3 class="mb-0">Bs. {{ number_format($totalADesembolsar, 0, ',', '.') }}</h3>
                    <small>Monto total</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Nóminas Pendientes de Aprobación -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-check-circle"></i> Nóminas Pendientes de Aprobación</h5>
                </div>
                <div class="card-body">
                    @if($nominasPendientes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Período</th>
                                    <th>Procesada por</th>
                                    <th>Empleados</th>
                                    <th>Monto Total</th>
                                    <th>Fecha Procesamiento</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($nominasPendientes as $nomina)
                                <tr>
                                    <td><strong>{{ $nomina->periodo }}</strong></td>
                                    <td>{{ $nomina->usuario->name ?? 'Sistema' }}</td>
                                    <td><span class="badge bg-info">{{ $nomina->empleados_procesados }}</span></td>
                                    <td>Bs. {{ number_format($nomina->monto_total, 2, ',', '.') }}</td>
                                    <td>{{ $nomina->fecha_procesamiento ? date('d/m/Y H:i', strtotime($nomina->fecha_procesamiento)) : '-' }}</td>
                                    <td>
                                        <a href="{{ route('nomina.show', $nomina) }}" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i> Revisar
                                        </a>
                                        <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalAutorizar{{ $nomina->id }}">
                                            <i class="bi bi-check"></i> Autorizar
                                        </button>
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalRechazar{{ $nomina->id }}">
                                            <i class="bi bi-x"></i> Rechazar
                                        </button>
                                    </td>
                                </tr>

                                <!-- Modal Autorizar -->
                                <div class="modal fade" id="modalAutorizar{{ $nomina->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title">Autorizar Nómina</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>¿Autorizar la nómina de <strong>{{ $nomina->periodo }}</strong>?</p>
                                                <p class="text-muted">Monto: Bs. {{ number_format($nomina->monto_total, 2, ',', '.') }}</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <form action="#" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success">Confirmar Autorización</button>
                                                </form>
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
                        <i class="bi bi-info-circle"></i> No hay nóminas pendientes de aprobación.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones de Exportación -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-download"></i> Exportación SIGEP</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Genera el archivo de pago compatible con el sistema SIGEP</p>
                    <button class="btn btn-primary btn-lg">
                        <i class="bi bi-file-earmark-arrow-down"></i> Generar Archivo SIGEP
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
