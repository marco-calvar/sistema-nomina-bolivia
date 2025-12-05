@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">➕ Crear Empleado</h1>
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
                <div class="card-header bg-primary text-white">
                    <h5>Formulario de Registro</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('rrhh.empleados.guardar') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Cédula de Identidad</label>
                                    <input type="text" name="cedula" class="form-control" placeholder="12345678" required value="{{ old('cedula') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nombre Completo</label>
                                    <input type="text" name="nombre" class="form-control" placeholder="Juan Pérez García" required value="{{ old('nombre') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Escalafón</label>
                                    <select name="escalafon_id" class="form-control" required>
                                        <option value="">Seleccionar escalafón...</option>
                                        @foreach($escalafones as $escalafon)
                                            <option value="{{ $escalafon->id }}" {{ old('escalafon_id') == $escalafon->id ? 'selected' : '' }}>
                                                {{ $escalafon->nombre }} - Bs. {{ $escalafon->salario_base }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Salario Base (Bs.)</label>
                                    <input type="number" name="salario_base" class="form-control" placeholder="0.00" step="0.01" required value="{{ old('salario_base') }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Correo Electrónico (opcional)</label>
                            <input type="email" name="email" class="form-control" placeholder="empleado@magisterio.bo" value="{{ old('email') }}">
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Teléfono (opcional)</label>
                            <input type="text" name="telefono" class="form-control" placeholder="+591 7123456" value="{{ old('telefono') }}">
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Estado</label>
                            <select name="estado" class="form-control" required>
                                <option value="activo" {{ old('estado') == 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ old('estado') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-save"></i> Guardar Empleado
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
