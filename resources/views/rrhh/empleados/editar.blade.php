@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">✏️ Editar Empleado</h1>
                <a href="{{ route('rrhh.empleados.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5>Editar datos del empleado: {{ $empleado->nombre }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('rrhh.empleados.actualizar', $empleado) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Cédula de Identidad</label>
                                    <input type="text" name="cedula" class="form-control" value="{{ $empleado->cedula }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nombre Completo</label>
                                    <input type="text" name="nombre" class="form-control" value="{{ $empleado->nombre }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Escalafón</label>
                                    <select name="escalafon_id" class="form-control" required>
                                        @foreach($escalafones as $escalafon)
                                            <option value="{{ $escalafon->id }}" {{ $empleado->escalafon_id == $escalafon->id ? 'selected' : '' }}>
                                                {{ $escalafon->nombre }} - Bs. {{ $escalafon->salario_base }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Salario Base (Bs.)</label>
                                    <input type="number" name="salario_base" class="form-control" step="0.01" value="{{ $empleado->salario_base }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Correo Electrónico</label>
                            <input type="email" name="email" class="form-control" value="{{ $empleado->email ?? '' }}">
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control" value="{{ $empleado->telefono ?? '' }}">
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Estado</label>
                            <select name="estado" class="form-control" required>
                                <option value="activo" {{ $empleado->estado == 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ $empleado->estado == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save"></i> Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
