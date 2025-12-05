@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">📊 Comparativas de Nóminas</h1>
                <a href="{{ route('auditor.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Últimas 12 Nóminas Procesadas</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Período</th>
                                    <th>Empleados</th>
                                    <th>Total Base</th>
                                    <th>Total Bonificaciones</th>
                                    <th>Total Deducciones</th>
                                    <th>Total Líquido</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($nominas as $nomina)
                                    <tr>
                                        <td><strong>{{ $nomina->periodo }}</strong></td>
                                        <td>{{ $nomina->empleados_procesados }}</td>
                                        <td>Bs. {{ number_format($nomina->detalles->sum('salario_base'), 2) }}</td>
                                        <td>Bs. {{ number_format($nomina->detalles->sum('total_bonificaciones'), 2) }}</td>
                                        <td>Bs. {{ number_format($nomina->detalles->sum('total_deducciones'), 2) }}</td>
                                        <td><strong>Bs. {{ number_format($nomina->detalles->sum('salario_liquido'), 2) }}</strong></td>
                                        <td><span class="badge bg-info">{{ $nomina->estado }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No hay nóminas para comparar</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
