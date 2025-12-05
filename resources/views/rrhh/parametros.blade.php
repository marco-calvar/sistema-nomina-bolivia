@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">⚙️ Parámetros Salariales</h1>
                <a href="{{ route('rrhh.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <strong>Conceptos Salariales</strong> - Configuración de bonificaciones y deducciones aplicadas a todos los empleados.
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Conceptos Configurados</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Concepto</th>
                                    <th>Tipo</th>
                                    <th>Porcentaje</th>
                                    <th>Valor Fijo</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Bonificación por Antigüedad</td>
                                    <td><span class="badge bg-success">Bonificación</span></td>
                                    <td>5%</td>
                                    <td>---</td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Descuento AFP</td>
                                    <td><span class="badge bg-danger">Deducción</span></td>
                                    <td>10%</td>
                                    <td>---</td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Descuento Seguro</td>
                                    <td><span class="badge bg-danger">Deducción</span></td>
                                    <td>---</td>
                                    <td>Bs. 50.00</td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
